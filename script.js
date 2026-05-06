document.addEventListener('DOMContentLoaded', () => {
    const itemsBody = document.getElementById('items-body');
    const addItemBtn = document.getElementById('add-item');
    const subtotalEl = document.getElementById('subtotal');
    const totalTaxEl = document.getElementById('total-tax');
    const grandTotalEl = document.getElementById('grand-total');

    let rowCount = 1;

    function calculateTotals() {
        let subtotal = 0;
        let totalTax = 0;

        const rows = document.querySelectorAll('.item-row');
        rows.forEach(row => {
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const taxRate = parseFloat(row.querySelector('.tax-input').value) || 0;

            const rowSubtotal = qty * price;
            const rowTax = rowSubtotal * (taxRate / 100);
            const rowTotal = rowSubtotal + rowTax;

            row.querySelector('.row-total').textContent = rowSubtotal.toFixed(2);
            
            subtotal += rowSubtotal;
            totalTax += rowTax;
        });

        const grandTotal = subtotal + totalTax;

        subtotalEl.textContent = subtotal.toFixed(2);
        totalTaxEl.textContent = totalTax.toFixed(2);
        grandTotalEl.textContent = grandTotal.toFixed(2);
    }

    addItemBtn.addEventListener('click', () => {
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.innerHTML = `
            <td><input type="text" name="items[${rowCount}][desc]" placeholder="Item description" required></td>
            <td><input type="number" name="items[${rowCount}][qty]" value="1" min="1" class="qty-input"></td>
            <td><input type="number" name="items[${rowCount}][price]" value="0.00" step="0.01" class="price-input"></td>
            <td><input type="number" name="items[${rowCount}][tax]" value="0" min="0" max="100" class="tax-input"></td>
            <td><span class="row-total">0.00</span></td>
            <td><button type="button" class="btn btn-danger remove-item" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">&times;</button></td>
        `;
        itemsBody.appendChild(tr);
        rowCount++;
        calculateTotals();
    });

    itemsBody.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('tr').remove();
            calculateTotals();
        }
    });

    itemsBody.addEventListener('input', (e) => {
        if (e.target.classList.contains('qty-input') || 
            e.target.classList.contains('price-input') || 
            e.target.classList.contains('tax-input')) {
            calculateTotals();
        }
    });

    // Initial calculation
    calculateTotals();
});
