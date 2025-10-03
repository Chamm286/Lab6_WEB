<div class="add-item-section">
    <h2>Add Item</h2>

    <div class="session-info">
        <p><strong>Session ID:</strong> <?php echo session_id(); ?></p>
    </div>
    
    <form action="." method="post">
        <input type="hidden" name="action" value="add">
        <label>Product:</label>
        <select name="productkey">
            <?php 
            require_once('products.php');
            foreach ($products as $key => $product) : ?>
                <option value="<?php echo $key; ?>">
                    <?php echo $product['name']; ?> - $<?php echo $product['cost']; ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>
        
        <label>Quantity:</label>
        <select name="itemqty">
            <?php for ($i = 1; $i <= 10; $i++) : ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
            <?php endfor; ?>
        </select><br><br>
        
        <input type="submit" value="Add Item">
        <a href="." style="margin-left: 10px;">Cancel</a>
    </form>
    
    <p><a href=".?action=show_cart">Back to Cart</a></p>
</div>