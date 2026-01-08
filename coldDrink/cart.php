<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        img { width: 50px; height: 50px; object-fit: cover; }
        .total { font-weight: bold; font-size: 18px; }
        button { background: #ff4444; color: white; border: none; padding: 8px 16px; cursor: pointer; }
        button:hover { background: #cc0000; }
    </style>
</head>
<body>

    <?php include "header.php" ?>

    
    <h1>Your Shopping Cart</h1>
    
    <table id="cartTable">
        <thead>
            <tr>
                <th>Image</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="cartBody"></tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="total">Grand Total:</td>
                <td id="grandTotal" colspan="2"></td>
            </tr>
        </tfoot>
    </table>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const tbody = document.getElementById('cartBody');
        const grandTotalEl = document.getElementById('grandTotal');
        let grandTotal = 0;
        
        console.log('Cart loaded:', cart);
        
        if (cart.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6">Cart is empty</td></tr>';
            return;
        }
        
        cart.forEach((item, index) => {
            const priceNum = parseInt(item.price.replace(/[^\d]/g, '')); // Extract 250 from "250 Rs"
            const itemTotal = priceNum * item.quantity;
            grandTotal += itemTotal;
            
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><img src="${item.image}" alt="${item.name}"></td>
                <td>${item.name}</td>
                <td>${item.price}</td>
                <td>${item.quantity}</td>
                <td>${itemTotal} Rs</td>
                <td><button onclick="removeItem(${index})">Remove</button></td>
            `;
            tbody.appendChild(row);
        });
        
        grandTotalEl.textContent = `${grandTotal} Rs`;
    });
    
    function removeItem(index) {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        location.reload(); // Refresh to update display
    }
    </script>
</body>
</html>




