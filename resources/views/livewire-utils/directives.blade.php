<script data-navigate-once>
    document.addEventListener('livewire:init', function () {
        window.Livewire.directive('confirm-click', ({
            el,
            directive,
            component,
            cleanup
        }) => {
            let [message, callback] = directive.expression.split('|')
            let onClick = async e => {
                e.preventDefault();
                e.stopImmediatePropagation()
                let result = await Swal.fire({
                    text: message,
                    icon: "warning",
                    cancelButtonText: "@lang('dashboard.cancel')",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "@lang('dashboard.yes')"
                })
                if (!result.isConfirmed) {
                    return;
                }
                let [method, args] = callback.split('(')
                args = (args || '').replace(')', '').replace("'", '').replace(
                    "'", '').split(',').map(x => x.trim());

                const islandAttr = Array.from(el.attributes).find((attr) => attr.name
                    .startsWith('wire:island'));
                if (islandAttr) {
                    const islandName = islandAttr.value;
                    const islandMode = islandAttr.name.replace('wire:island', '').replace('.',
                        '');
                    Livewire.fireAction(component.$wire.__instance, method.trim(), [args], {
                        island: {
                            name: islandName,
                            mode: islandMode || 'morph'
                        },
                    })
                } else {
                    component.$wire.$call(method.trim(), ...args)
                }
            }
            el.addEventListener('click', onClick, {
                capture: true
            })
            cleanup(() => {
                el.removeEventListener('click', onClick)
            })
        })


    })
</script>

{{-- <script data-navigate-once>
    document.addEventListener('livewire:initialized', () => {
        Livewire.hook('request', ({ respond }) => {
            respond(async ({ status, response }) => {
                const $data = await response.json();
                console.log($data);
                // response.json().then(data => {
                //     if (data.effects && data.effects.errors && Object.keys(data.effects.errors).length > 0) {
                //         console.log('الأخطاء وصلت يا ريس:', data.effects.errors);
                //         window.dispatchEvent(new CustomEvent('errors-updated', { detail: data.effects.errors }));
                //     }
                // });
            });
        });
    });

</script> --}}
