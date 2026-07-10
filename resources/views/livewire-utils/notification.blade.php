<script data-navigate-once>
    document.addEventListener('livewire:initialized', () => {
        window.Livewire.on('alert', function (data) {
            new Swal({
                title: data.title ?? '',
                text: data.message,
                timer: 2000,
                icon: data.type || data.icon,
                confirmButtonText: '@lang('dashboard.yes')',
                showCancelButton: false,
                showCloseButton: true,
            })
        })

        window.Livewire.on('toast', function (data) {
            const op = {
                rtl: {{ \App\Support\Locales::direction() === 'rtl' ? 'true' : 'false' }},
                position: "{{ \App\Support\Locales::direction() === 'rtl' ? 'top-left' : 'top-right' }}",
                autoClose: 5000,
                hideProgressBar: false,
                closeOnClick: true,
                pauseOnHover: true,
                draggable: true,
                progress: true,
            }
            if (data.type === 'success' || data.icon === 'success') {
                toastr.success(data.body, op);
            } else if (data.type === 'info' || data.icon === 'info') {
                toastr.info(data.body, op);
            } else if (data.type === 'warning' || data.icon === 'warning') {
                toastr.warning(data.body, op);
            } else if (data.type === 'error' || data.icon === 'error') {
                toastr.error(data.body, op);
            }

        })
        window.Livewire.on('redirect', function ($data) {
            setTimeout(function () {
                Livewire.navigate($data.route);
            }, $data.after)
        })

    })
</script>
<script>
    window.langHandler = (lang) => ({
        lang,
        check(value) {
            const condition = this[`__${this.lang}Condition`];
            if (condition) {
                return condition(value);
            }
            throw new Error(`Condition for language ${this.lang} not found`);
        },
        __arCondition(value) {
            return new RegExp('^[\\u0600-\\u06FF\\s0-9-_]*$').test(value);
        },
        __enCondition(value) {
            return new RegExp('^[a-zA-Z\\s0-9-_]*$').test(value);
        }
    })
</script>
<script data-navigate-once>
    document.addEventListener('alpine:init', () => {
        Alpine.magic('toast', ($el) => {
            return (data) => {
                const op = {
                    rtl: {{ \App\Support\Locales::direction() === 'rtl' ? 'true' : 'false' }},
                    position: "{{ \App\Support\Locales::direction() === 'rtl' ? 'top-left' : 'top-right' }}",
                    autoClose: 5000,
                    hideProgressBar: false,
                    closeOnClick: true,
                    pauseOnHover: true,
                    draggable: true,
                    progress: true,
                }
                if (data.type === 'success' || data.icon === 'success') {
                    toastr.success(data.body, op);
                } else if (data.type === 'info' || data.icon === 'info') {
                    toastr.info(data.body, op);
                } else if (data.type === 'warning' || data.icon === 'warning') {
                    toastr.warning(data.body, op);
                } else if (data.type === 'error' || data.icon === 'error') {
                    toastr.error(data.body, op);
                }
            }
        })
        Alpine.magic('alert', (el) => {
            return (data) => {
                new Swal({
                    title: data.title ?? '',
                    text: data.message,
                    timer: 2000,
                    icon: data.type || data.icon,
                    confirmButtonText: '@lang('dashboard.yes')',
                    showCancelButton: false,
                    showCloseButton: true,
                })
            }
        })
        Alpine.magic('redirect', (el) => {
            return (data) => {
                setTimeout(function () {
                    Livewire.navigate(data.route);
                }, data.after)
            }
        })

        Alpine.directive('lang', (el, { value, modifiers, expression }, { Alpine, effect, cleanup }) => {

            let handler = (e) => {
                let value = e.target.value;
                while (!window.langHandler(expression).check(value)) {
                    value = value.slice(0, -1);
                }
                e.target.value = value;
            }
            el.addEventListener('input', handler)
            cleanup(() => {
                el.removeEventListener('input', handler)
            })
        })
        Alpine.directive('slug', (el, { value, modifiers, expression }, { Alpine, effect, cleanup, evaluateLater }) => {
            const handler = evaluateLater(expression)
            effect(() => {
                handler(value => {
                    el.value = value
                        .toString()
                        .toLowerCase()
                        .replace(/\s+/g, '-')
                        .replace(/[^\w\u0621-\u064A\-]+/g, '')
                        .replace(/\-\-+/g, '-')
                        .replace(/^-+/, '')
                        .replace(/-+$/, '');
                    // el.dispatchEvent(new Event('input'))
                });
            })
        })
    })



</script>
