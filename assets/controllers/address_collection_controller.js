import { Controller } from '@hotwired/stimulus';

/* stimulusFetch: lazy */
export default class extends Controller {
    static targets = ['collection', 'item'];

    static values = {
        index: Number,
        prototype: String,
    };

    connect() {
        this.refreshCities();
        this.refreshRemoveButtons();
    }

    add(event) {
        event.preventDefault();

        const item = this.buildItem(this.indexValue);
        this.collectionTarget.appendChild(item);
        this.indexValue++;

        this.refreshCitiesForItem(item);
        this.refreshRemoveButtons();
    }

    remove(event) {
        event.preventDefault();

        if (this.itemTargets.length <= 1) {
            return;
        }

        event.target.closest('[data-address-collection-item]')?.remove();
        this.refreshRemoveButtons();
    }

    provinceChanged(event) {
        const item = event.target.closest('[data-address-collection-item]');

        if (item) {
            this.refreshCitiesForItem(item);
        }
    }

    itemTargetConnected(element) {
        this.refreshCitiesForItem(element);
        this.refreshRemoveButtons();
    }

    itemTargetDisconnected() {
        this.refreshRemoveButtons();
    }

    buildItem(index) {
        const template = document.createElement('template');
        template.innerHTML = this.prototypeValue.replace(/__name__/g, index).trim();

        return template.content.firstElementChild;
    }

    refreshCities() {
        this.itemTargets.forEach((item) => this.refreshCitiesForItem(item));
    }

    refreshCitiesForItem(item) {
        const province = item.querySelector('[data-address-collection-target="province"]')?.value ?? '';
        const city = item.querySelector('[data-address-collection-target="city"]');

        if (!city) {
            return;
        }

        Array.from(city.options).forEach((option) => {
            const optionProvince = option.dataset.province ?? '';
            const isPlaceholder = option.value === '';
            const isVisible = isPlaceholder || optionProvince === province;

            option.hidden = !isVisible;
            option.disabled = !isVisible;
        });

        if (city.selectedOptions[0]?.disabled) {
            city.value = '';
        }
    }

    refreshRemoveButtons() {
        const canRemove = this.itemTargets.length > 1;

        this.itemTargets.forEach((item) => {
            const button = item.querySelector('[data-action*="address-collection#remove"]');

            if (!button) {
                return;
            }

            button.disabled = !canRemove;
            button.textContent = canRemove ? 'Remove address' : 'Keep first address';
        });
    }
}
