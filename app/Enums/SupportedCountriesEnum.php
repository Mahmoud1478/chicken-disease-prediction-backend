<?php

declare(strict_types=1);

namespace App\Enums;

use function str;

enum SupportedCountriesEnum: string
{
    case AE = 'AE'; // United Arab Emirates
    case SA = 'KSA'; // Saudi Arabia
    case EG = 'EG'; // Egypt
    //    case JO = 'JO'; // Jordan
    case KW = 'KW'; // Kuwait
    case QA = 'QA'; // Qatar
    case OM = 'OM'; // Oman
    case BH = 'BH'; // Bahrain
    //    case LB = 'LB'; // Lebanon
    //    case SY = 'SY'; // Syria
    case IQ = 'IQ'; // Iraq

    public function flag(): string
    {
        $name = str($this->name())->lower()->slug('-');

        return asset(sprintf('bootstrap/media/flags/%s.svg', $name));
    }

    public function name(): string
    {
        return match ($this) {
            self::AE => 'United Arab Emirates',
            self::SA => 'Saudi Arabia',
            self::EG => 'Egypt',
            //      self::JO => 'Jordan',
            self::KW => 'Kuwait',
            self::QA => 'Qatar',
            self::OM => 'Oman',
            self::BH => 'Bahrain',
            //      self::LB => 'Lebanon',
            //      self::SY => 'Syria',
            self::IQ => 'Iraq',
        };
    }
}
