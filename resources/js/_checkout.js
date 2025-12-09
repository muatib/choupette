/**
 * Update the shipping cost and total price based on the selected shipping method.
 */

document.addEventListener('DOMContentLoaded', function() {
    const shippingInputs = document.querySelectorAll('input[name="shipping_method"]');
    const shippingCostElement = document.querySelector('.js-shipping-cost');
    const totalElement = document.querySelector('.js-total');

    // Récupérer le sous-total depuis un attribut data sur un élément HTML
    const subtotalElement = document.querySelector('[data-subtotal]');
    const subtotal = subtotalElement ? parseFloat(subtotalElement.dataset.subtotal) : 0;

    /**
     * Format a price in euros with two decimal places and a comma separator.
     * @param {number} price - The price to format.
     * @return {string} The formatted price.
     */
    function formatPrice(price) {
        return price.toFixed(2).replace('.', ',') + ' €';
    }

    /**
     * Update the shipping cost and total price based on the selected shipping method.
     * @param {number} shippingCost - The cost of the selected shipping method.
     */
    function updateTotals(shippingCost) {
        const total = subtotal + shippingCost;
        shippingCostElement.textContent = formatPrice(shippingCost);
        totalElement.textContent = formatPrice(total);
    }

    // Update the totals when the user selects a shipping method
    shippingInputs.forEach(input => {
        input.addEventListener('change', function() {
            const shippingCost = this.value === 'express' ? 15 : 5;
            updateTotals(shippingCost);
        });
    });
});

