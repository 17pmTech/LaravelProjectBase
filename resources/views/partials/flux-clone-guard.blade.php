{{--
    Herd Studio renders page previews with html2canvas-pro, which clones the DOM
    node-by-node. Cloning a Flux custom element constructs it while detached and
    empty, so Flux's `boot()` dereferences a null parent or missing trigger and
    logs errors/warnings. Real components are always server-rendered in place, so
    skipping boot for these synthetic clones is safe and keeps the console clean
    without changing any menu, dropdown or tooltip behaviour.
--}}
<script data-navigate-once>
    (() => {
        const guard = (name, isDetached) => {
            const component = customElements.get(name);

            if (!component || component.prototype.__fluxDetachedBootGuard) {
                return;
            }

            const boot = component.prototype.boot;

            component.prototype.boot = function () {
                if (isDetached(this)) {
                    return;
                }

                return boot.call(this);
            };

            component.prototype.__fluxDetachedBootGuard = true;
        };

        guard('ui-menu', (element) => !element.parentElement);
        guard('ui-tooltip', (element) => !element.firstElementChild);
        guard('ui-dropdown', (element) => !element.firstElementChild);
    })();
</script>
