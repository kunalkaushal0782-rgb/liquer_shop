document.addEventListener('DOMContentLoaded', function() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const cartContainer = document.getElementById('cart-items'); // Update ID to match your HTML
    
    if (cart.length === 0) {
        cartContainer.innerHTML = '<p>Your cart is empty</p>';
        return;
    }
    
    let total = 0;
    cartContainer.innerHTML = cart.map((item, index) => {
        const subtotal = parseFloat(item.price) * item.quantity;
        total += subtotal;
        return `
            <div class="cart-item">
                <img src="${item.image}" alt="${item.name}" style="width: 50px;">
                <span>${item.name}</span>
                <span>Price: ${item.price}</span>
                <span>Qty: ${item.quantity}</span>
                <span>Subtotal: ${subtotal.toFixed(2)}</span>
                <button onclick="removeItem(${index})">Remove</button>
            </div>
        `;
    }).join('');
    
    // Add total display
    document.getElementById('cart-total').innerHTML = `Total: ${total.toFixed(2)}`;
});
