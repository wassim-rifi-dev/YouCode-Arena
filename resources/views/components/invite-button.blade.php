<button
    type="button"
    data-link="{{ route('home') }}"
    data-copied="{{ __('Link copied!') }}"
    data-manual="{{ __('Copy this link:') }}"
    {{ $attributes->class('flex cursor-pointer items-center justify-center gap-2 border-2 border-black bg-[#ffd03f] px-6 font-bold text-black hover:bg-[#f2c01c] focus-visible:outline-4 focus-visible:outline-black') }}
    onclick="
        const label = this.querySelector('[aria-live]');
        const original = label.dataset.label;
        const showLink = () => window.prompt(this.dataset.manual, this.dataset.link);

        // The clipboard is only available over HTTPS or on localhost.
        if (! navigator.clipboard) {
            showLink();

            return;
        }

        navigator.clipboard.writeText(this.dataset.link).then(() => {
            label.textContent = this.dataset.copied;
            setTimeout(() => label.textContent = original, 2000);
        }, showLink);
    "
>
    <flux:icon.link class="size-5" />
    <span aria-live="polite" data-label="{{ __('Invite a friend') }}">{{ __('Invite a friend') }}</span>
</button>
