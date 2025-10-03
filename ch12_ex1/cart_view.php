<div class="cart-section">
    <h2>Your Cart</h2>

    <div class="session-info">
        <p><strong>Session ID:</strong> <?php echo session_id(); ?></p>
    </div>
    
    <?php 
    $cart_items = get_cart_items();
    if (empty($cart_items)) : ?>
        <p>There are no items in your cart.</p>
    <?php else : ?>
        <form action="." method="post">
            <input type="hidden" name="action" value="update">
            <table>
                <tr>
                    <th>Item</th>
                    <th>Item Cost</th>
                    <th>Quantity</th>
                    <th>Item Total</th>
                </tr>
                <?php foreach ($cart_items as $key => $item) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>$<?php echo number_format($item['cost'], 2); ?></td>
                        <td>
                            <input type="number" name="newqty[<?php echo $key; ?>]" 
                                   value="<?php echo $item['qty']; ?>" min="0" max="99" size="3">
                        </td>
                        <td>$<?php echo number_format($item['total'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3"><strong>Subtotal</strong></td>
                    <td><strong>$<?php echo number_format(get_subtotal(), 2); ?></strong></td>
                </tr>
            </table>
            <input type="submit" value="Update Cart">
        </form>
        <p>Click "Update Cart" to update quantities in your cart. Enter a quantity of 0 to remove an item.</p>
    <?php endif; ?>
    
    <p><a href=".?action=show_add_item">Add Item</a></p>
    <p><a href=".?action=empty_cart">Empty Cart</a></p>
    <p><a href=".?action=end_session">End Session and Delete Cookie</a></p>
</div>