
document.addEventListener('DOMContentLoaded', function () {
    const productContainers = document.querySelectorAll('.item1, .item2');

    productContainers.forEach((container, index) => {  // ← index defined HERE
        const addToCartBtn = container.querySelector('button:last-of-type');
        const qtyInput = container.querySelector('input[type="number"]');
        const priceBtn = container.querySelector('button:first-of-type');
        const img = container.querySelector('img');

        if (!addToCartBtn || !qtyInput) return;

        addToCartBtn.addEventListener('click', function () {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const productName = `Beer Product ${index + 1}`;  // ← Uses index from loop
            const existingIndex = cart.findIndex(i => i.name === productName);

            console.log('Product clicked:', productName, 'Qty:', qtyInput.value);  // Debug

            if (existingIndex >= 0) {
                // ✅ NOW WORKS: Updates EXISTING item quantity
                cart[existingIndex].quantity += parseInt(qtyInput.value);
                console.log('Updated existing item at index:', existingIndex);
            } else {
                // Add NEW product
                cart.push({
                    name: productName,
                    price: priceBtn.textContent.trim(),
                    quantity: parseInt(qtyInput.value),
                    image: img.src
                });
                console.log('Added new item');
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            // window.location.href = 'cart.html';
        });
    });
});