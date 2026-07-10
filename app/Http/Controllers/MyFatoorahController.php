<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Config;
use MyFatoorah\Library\API\Payment\MyFatoorahPayment;
use MyFatoorah\Library\API\Payment\MyFatoorahPaymentEmbedded;
use MyFatoorah\Library\API\Payment\MyFatoorahPaymentStatus;
use MyFatoorah\Library\MyFatoorah;

class MyFatoorahController extends Controller
{
    /**
     * @var array{apiKey: string, isTest: bool, countryCode: string}
     */
    public array $mfConfig = [
        'apiKey' => '',
        'isTest' => true,
        'countryCode' => '',
    ];

    // -----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * Initiate MyFatoorah Configuration
     */
    public function __construct()
    {
        $this->mfConfig = [
            'apiKey' => Config::string('myfatoorah.api_key', ''),
            'isTest' => Config::boolean('myfatoorah.test_mode', true),
            'countryCode' => Config::string('myfatoorah.country_iso', ''),
        ];
    }

    // -----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * Redirect to MyFatoorah Invoice URL
     * Provide the index method with the order id and (payment method id or session id)
     */
    public function index(): JsonResponse|RedirectResponse
    {
        try {
            // For example: pmid=0 for MyFatoorah invoice or pmid=1 for Knet in test mode
            $paymentId = $this->toIdentifier(request()->input('pmid'), 0);
            $sessionId = $this->toNullableString(request()->input('sid'));
            $orderId = $this->toIdentifier(request()->input('oid'), 147);

            $curlData = $this->getPayLoadData($orderId);

            $mfObj = new MyFatoorahPayment($this->mfConfig);
            $payment = $mfObj->getInvoiceURL($curlData, $paymentId, $orderId, $sessionId);

            $invoiceUrl = $payment['invoiceURL'] ?? null;

            throw_if(! is_string($invoiceUrl) || $invoiceUrl === '', Exception::class, 'invoiceUrlMissing');

            return redirect($invoiceUrl);
        } catch (Exception $exception) {
            $exMessage = __('myfatoorah.'.$exception->getMessage());

            return response()->json(['IsSuccess' => 'false', 'Message' => $exMessage]);
        }
    }

    // -----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * Get MyFatoorah Payment Information
     * Provide the callback method with the paymentId
     */
    public function callback(): JsonResponse
    {
        try {
            $paymentId = $this->toIdentifier(request()->input('paymentId'), '');

            $data = $this->fetchPaymentStatus($paymentId, 'PaymentId');

            $message = $this->getTestMessage($data->InvoiceStatus, $data->InvoiceError);

            $response = ['IsSuccess' => true, 'Message' => $message, 'Data' => $data];
        } catch (Exception $exception) {
            $exMessage = __('myfatoorah.'.$exception->getMessage());
            $response = ['IsSuccess' => 'false', 'Message' => $exMessage];
        }

        return response()->json($response);
    }

    // -----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * Example on how to Display the enabled gateways at your MyFatoorah account to be displayed on the checkout page
     * Provide the checkout method with the order id to display its total amount and currency
     */
    public function checkout(): Factory|View
    {
        try {
            // You can get the data using the order object in your system
            $order = $this->getTestOrderData();

            // You can replace this variable with customer Id in your system
            $customerId = $this->toNullableString(request()->input('customerId'));

            // You can use the user defined field if you want to save card
            $userDefinedField = Config::boolean('myfatoorah.save_card', false) && $customerId !== null
                ? 'CK-'.$customerId
                : '';

            // Get the enabled gateways at your MyFatoorah acount to be displayed on checkout page
            $mfObj = new MyFatoorahPaymentEmbedded($this->mfConfig);
            $paymentMethods = $mfObj->getCheckoutGateways($order['total'], $order['currency'], Config::boolean('myfatoorah.register_apple_pay', false));

            throw_if(empty($paymentMethods['all']), Exception::class, 'noPaymentGateways');

            // Generate MyFatoorah session for embedded payment
            $mfSession = $mfObj->getEmbeddedSession($userDefinedField);

            // Get Environment url
            $isTest = $this->mfConfig['isTest'];
            $vcCode = $this->mfConfig['countryCode'];

            $countries = MyFatoorah::getMFCountries();
            $jsDomain = $isTest ? $countries[$vcCode]['testPortal'] : $countries[$vcCode]['portal'];

            return view()->make('myfatoorah.checkout', ['mfSession' => $mfSession, 'paymentMethods' => $paymentMethods, 'jsDomain' => $jsDomain, 'userDefinedField' => $userDefinedField]);
        } catch (Exception $exception) {
            $exMessage = __('myfatoorah.'.$exception->getMessage());

            return view()->make('myfatoorah.error', ['exMessage' => $exMessage]);
        }
    }

    // -----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * Example on how the webhook is working when MyFatoorah try to notify your system about any transaction status update
     */
    public function webhook(Request $request): JsonResponse|Response
    {
        try {
            // Validate webhook_secret_key
            $secretKey = Config::string('myfatoorah.webhook_secret_key', '');
            if ($secretKey === '') {
                return response(null, 404);
            }

            // Validate MyFatoorah-Signature
            $mfSignature = $request->header('MyFatoorah-Signature');
            if (! is_string($mfSignature) || $mfSignature === '') {
                return response(null, 404);
            }

            // Validate input
            $body = $request->getContent();
            $input = json_decode($body, true);

            if (! is_array($input)) {
                return response(null, 404);
            }

            $data = $input['Data'] ?? null;
            $eventType = $input['EventType'] ?? null;

            if (! is_array($data) || $data === [] || $eventType !== 1) {
                return response(null, 404);
            }

            // Validate Signature
            if (! MyFatoorah::isSignatureValid($data, $secretKey, $mfSignature, $eventType)) {
                return response(null, 404);
            }

            // Update Transaction status on your system
            $result = $this->changeTransactionStatus($data);

            return response()->json($result);
        } catch (Exception $exception) {
            $exMessage = __('myfatoorah.'.$exception->getMessage());

            return response()->json(['IsSuccess' => false, 'Message' => $exMessage]);
        }
    }

    // -----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * Narrow a raw request value down to the int|string identifier shape the MyFatoorah SDK expects,
     * falling back to $default when the value isn't a non-empty int or string.
     */
    private function toIdentifier(mixed $value, int|string $default): int|string
    {
        if (is_int($value)) {
            return $value;
        }

        return is_string($value) && $value !== '' ? $value : $default;
    }

    // -----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * Narrow a raw request value down to a non-empty string, or null when it isn't one.
     */
    private function toNullableString(mixed $value): ?string
    {
        return is_string($value) && $value !== '' ? $value : null;
    }

    // -----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * Fetch the MyFatoorah payment status payload, narrowed to the shape this controller relies on.
     * The SDK dynamically decorates the decoded API response with InvoiceStatus/InvoiceError before
     * returning it (see MyFatoorahPaymentStatus::getSuccessData()/getErrorData()).
     *
     * @return object{InvoiceStatus: string, InvoiceError: string}
     */
    private function fetchPaymentStatus(int|string $keyId, string $keyType): object
    {
        $mfObj = new MyFatoorahPaymentStatus($this->mfConfig);

        /** @var object{InvoiceStatus: string, InvoiceError: string} $data */
        $data = $mfObj->getPaymentStatus($keyId, $keyType);

        return $data;
    }

    // -----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * Example on how to map order data to MyFatoorah
     * You can get the data using the order object in your system
     *
     * @return array{CustomerName: string, InvoiceValue: int, DisplayCurrencyIso: string, CustomerEmail: string, CallBackUrl: string, ErrorUrl: string, MobileCountryCode: string, CustomerMobile: string, Language: string, CustomerReference: int|string|null, SourceInfo: string}
     */
    private function getPayLoadData(int|string|null $orderId = null): array
    {
        $callbackURL = route('myfatoorah.callback');

        // You can get the data using the order object in your system
        $order = $this->getTestOrderData();

        return [
            'CustomerName' => 'FName LName',
            'InvoiceValue' => $order['total'],
            'DisplayCurrencyIso' => $order['currency'],
            'CustomerEmail' => 'test@test.com',
            'CallBackUrl' => $callbackURL,
            'ErrorUrl' => $callbackURL,
            'MobileCountryCode' => '+965',
            'CustomerMobile' => '12345678',
            'Language' => 'en',
            'CustomerReference' => $orderId,
            'SourceInfo' => 'Laravel '.app()::VERSION.' - MyFatoorah Package '.MYFATOORAH_LARAVEL_PACKAGE_VERSION,
        ];
    }

    // -----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * @return array{total: int, currency: string}
     */
    private function getTestOrderData(): array
    {
        return [
            'total' => 15,
            'currency' => 'KWD',
        ];
    }

    // -----------------------------------------------------------------------------------------------------------------------------------------

    private function getTestMessage(string $status, string $error): ?string
    {
        if ($status === 'Paid') {
            return 'Invoice is paid.';
        }

        if ($status === 'Failed') {
            return 'Invoice is not paid due to '.$error;
        }

        if ($status === 'Expired') {
            return $error;
        }

        return null;
    }

    // -----------------------------------------------------------------------------------------------------------------------------------------

    /**
     * @param  array<array-key, mixed>  $inputData
     * @return array{IsSuccess: bool, Message: string|null, Data: array<array-key, mixed>}
     */
    private function changeTransactionStatus(array $inputData): array
    {
        // 2. Get MyFatoorah invoice id
        $invoiceId = $this->toIdentifier($inputData['InvoiceId'] ?? null, '');

        // 3. Check order status at MyFatoorah side
        if (($inputData['TransactionStatus'] ?? null) === 'SUCCESS') {
            $status = 'Paid';
            $error = '';
        } else {
            $data = $this->fetchPaymentStatus($invoiceId, 'InvoiceId');

            $status = $data->InvoiceStatus;
            $error = $data->InvoiceError;
        }

        $message = $this->getTestMessage($status, $error);

        // 4. Update order transaction status on your system
        return ['IsSuccess' => true, 'Message' => $message, 'Data' => $inputData];
    }

    // -----------------------------------------------------------------------------------------------------------------------------------------
}
