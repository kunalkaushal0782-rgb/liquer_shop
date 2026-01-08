
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beer Section</title>
    <link href="beer.css" rel="stylesheet"/>
    <script src="beer.js"></script>
    
    
</head>
<body>
    <?php include "header.php" ?>
    <!-- Animated bubbles -->
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>

    <div class="main">
        
        <div class="nav"> 
            
            <div class="heading">
                
                <h1>Beer Section</h1>
            </div>
        </div>

        <div class="product1">
            <div class="item1">
                <img src="beer2.jpeg" alt="Beer Product">
                <div>
                    <button>200 Rs</button>
                    <div class="quantity-selector">
                        <label for="qty1">Qty:</label>
                        <input type="number" id="qty1" name="quantity" value="1" min="1" max="99">
                    </div>
                    <button onclick="">Add to Cart</button>
                </div>
            </div>



            <div class="item2">
                <img src="beer3.jpeg" alt="Beer Product">
                <div>
                    <button>200 Rs</button>
                    <div class="quantity-selector">
                        <label for="qty1">Qty:</label>
                        <input type="number" id="qty1" name="quantity" value="1" min="1" max="99">
                    </div>
                    <button>Add to Cart</button>
                </div>
            </div>

            <div class="item1">
                <img src="beer4.jpeg" alt="Beer Product">
                <div>
                    <button>95 Rs</button>
                    <div class="quantity-selector">
                        <label for="qty1">Qty:</label>
                        <input type="number" id="qty1" name="quantity" value="1" min="1" max="99">
                    </div>
                    <button>Add to Cart</button>
                </div>
            </div>
            <div class="item2">
                <img src="beer5.jpeg" alt="Beer Product">
                <div>
                    <button>200 Rs</button>
                    <div class="quantity-selector">
                        <label for="qty1">Qty:</label>
                        <input type="number" id="qty1" name="quantity" value="1" min="1" max="99">
                    </div>
                    <button>Add to Cart</button>
                </div>
            </div>

            <div class="item1">
                <img src="beer7.webp" alt="Beer Product">
                <div>
                    <button>200 Rs</button>
                    <div class="quantity-selector">
                        <label for="qty1">Qty:</label>
                        <input type="number" id="qty1" name="quantity" value="1" min="1" max="99">
                    </div>
                    <button>Add to Cart</button>
                </div>
            </div>
            <div class="item2">
                <img src="beer8.jpeg" alt="Beer Product">
                <div>
                    <button>180 Rs</button>
                    <div class="quantity-selector">
                        <label for="qty1">Qty:</label>
                        <input type="number" id="qty1" name="quantity" value="1" min="1" max="99">
                    </div>
                    <button>Add to Cart</button>
                </div>
            </div>

            <div class="item1">
                <img src="beer9.jpeg" alt="Beer Product">
                <div>
                    <button>120 Rs</button>
                    <div class="quantity-selector">
                        <label for="qty1">Qty:</label>
                        <input type="number" id="qty1" name="quantity" value="1" min="1" max="99">
                    </div>
                    <button>Add to Cart</button>
                </div>
            </div>
            <div class="item2">
                <img src="beer10.jpeg" alt="Beer Product">
                <div>
                    <button>180 Rs</button>
                    <div class="quantity-selector">
                        <label for="qty1">Qty:</label>
                        <input type="number" id="qty1" name="quantity" value="1" min="1" max="99">
                    </div>
                    <button>Add to Cart</button>
                </div>
            </div>

            <div class="item1">
                <img src="beer11.jpeg" alt="Beer Product">
                <div>
                    <button>200 Rs</button>
                    <div class="quantity-selector">
                        <label for="qty1">Qty:</label>
                        <input type="number" id="qty1" name="quantity" value="1" min="1" max="99">
                    </div>
                    <button>Add to Cart</button>
                </div>
            </div>
            <div class="item2">
                <img src="beer12.jpeg" alt="Beer Product">
                <div>
                    <button>150 Rs</button>
                    <div class="quantity-selector">
                        <label for="qty1">Qty:</label>
                        <input type="number" id="qty1" name="quantity" value="1" min="1" max="99">
                    </div>
                    <button>Add to Cart</button>
                </div>
            </div>

            <div class="item1">
                <img src="beer13.jpeg" alt="Beer Product">
                <div>
                    <button>200 Rs</button>
                        
         

                    <div class="quantity-selector">
                        <label for="qty1">Qty:</label>
                        <input type="number" id="qty1" name="quantity" value="1" min="1" max="99">
                    </div>
                    <button>Add to Cart</button>
                </div>
            </div>
            <div class="item2">
                <img src="beer14.jpeg" alt="Beer Product">
                <div>
                    <button>100 Rs</button>
                    <div class="quantity-selector">
                        <label for="qty1">Qty:</label>
                        <input type="number" id="qty1" name="quantity" value="1" min="1" max="99">
                    </div>
                    <button>Add to Cart</button>
                </div>
            </div>
        </div>
    </div>

  
</body>
<script>
    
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
</script>

</html>