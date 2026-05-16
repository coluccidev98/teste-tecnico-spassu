import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['openBtn', 'closeBtn', 'shadowLayer', 'menu'];

    openMenu() {
        this.toggleButtons();

        // Handle shadow layer animation
        this.shadowLayerTarget.classList.remove('d-none', 'fade-out');
        this.shadowLayerTarget.classList.add('fade-in');

        // Handle menu animation
        this.menuTarget.classList.remove('d-none', 'slide-out');
        this.menuTarget.classList.add('slide-in');
    }

    closeMenu() {
        this.toggleButtons();

        // Handle shadow layer exit animation
        this.shadowLayerTarget.classList.add('fade-out');
        this.shadowLayerTarget.classList.remove('fade-in');

        // Handle menu exit animation
        this.menuTarget.classList.add('slide-out');
        this.menuTarget.classList.remove('slide-in');

        // Clean up classes after animations finish
        window.setTimeout(() => {
            this.menuTarget.classList.add('d-none');
            this.shadowLayerTarget.classList.add('d-none');
        }, 300);
    }

    toggleButtons() {
        this.openBtnTarget.classList.toggle('d-none');
        this.closeBtnTarget.classList.toggle('d-none');
    }
}
