<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="row">
    <div class="col-md-7">
        <h4 class="mb-4 font-weight-bold text-uppercase"><i class="fas fa-store mr-2"></i> Shop Products</h4>
        <div class="row">
            <?php if(!empty($products)): ?>
                <?php foreach($products as $p): ?>
                <div class="col-md-12 mb-3">
                    <div class="card border-0 shadow-sm rounded-lg overflow-hidden transition-hover">
                        <div class="card-body d-flex align-items-center">
                            <div class="product-info flex-grow-1">
                                <h5 class="mb-1 font-weight-bold"><?php echo $p['name']; ?></h5>
                                <p class="text-muted small mb-2"><?php echo $p['description']; ?></p>
                                <h6 class="text-success font-weight-bold mb-0">₹<?php echo number_format($p['price']); ?></h6>
                            </div>
                            <div class="action-area">
                                <button class="btn btn-primary btn-sm px-4 rounded-pill shadow-sm" 
                                        onclick="addToCart(this)" 
                                        data-id="<?php echo $p['id']; ?>" 
                                        data-name="<?php echo $p['name']; ?>" 
                                        data-price="<?php echo $p['price']; ?>">
                                    <i class="fas fa-cart-plus mr-1"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-5">
        <div class="sticky-top" style="top: 20px;">
            <h4 class="mb-4 font-weight-bold text-uppercase d-flex justify-content-between">
                <span><i class="fas fa-shopping-bag mr-2"></i> My Cart</span>
                <span class="badge badge-primary rounded-pill" id="cart-count">0</span>
            </h4>
            <div class="card border-0 shadow rounded-lg">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 px-4">Item</th>
                                    <th class="border-0 text-center">Qty</th>
                                    <th class="border-0 text-right px-4">Total</th>
                                    <th class="border-0"></th>
                                </tr>
                            </thead>
                            <tbody id="cart-body">
                                <tr><td colspan="4" class="text-center py-5 text-muted">Your cart is empty</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .transition-hover:hover { transform: translateY(-3px); transition: 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important; }
    .rounded-lg { border-radius: 12px; }
    .btn-primary { background: #4e73df; border: none; }
    .btn-primary:hover { background: #2e59d9; }
</style>
<script>
function addToCart(btn) {
    var p_id = $(btn).data('id');
    var p_name = $(btn).data('name');
    var p_price = $(btn).data('price');

    $(btn).prop('disabled', true).text('Adding...');

    $.ajax({
        url: "<?php echo base_url('cart/add_item'); ?>",
        type: "POST",
        data: { id: p_id, name: p_name, price: p_price },
        dataType: "JSON",
        success: function(res) {
            if(res.status == 'success') {
                $('#cart-count').text(res.count); // Count update
                $('#cart-body').html(res.cart_html); // Table update (Dynamic)
            }
            $(btn).prop('disabled', false).text('Add to Cart');
        }
    });
}
function directAdd(id, name, price) {
    $.ajax({
        url: "<?php echo base_url('cart/add_item'); ?>",
        type: "POST",
        data: { id: id, name: name, price: price },
        dataType: "JSON",
        success: function(res) {
            $('#cart-count').text(res.count);
            $('#cart-body').html(res.cart_html);
        }
    });
}
function removeItem(id) {
    $.ajax({
        url: "<?php echo base_url('cart/remove_item'); ?>",
        type: "POST",
        data: { id: id },
        dataType: "JSON",
        success: function(res) {
            $('#cart-count').text(res.count);
            $('#cart-body').html(res.cart_html);
        }
    });
}
function fullDelete(id) {
    if(confirm('Are you sure you want to delete this product?')) {
        $.ajax({
            url: "<?php echo base_url('cart/full_delete'); ?>",
            type: "POST",
            data: { id: id },
            dataType: "JSON",
            success: function(res) {
                if(res.status == 'success') {
                    $('#cart-count').text(res.count);
                    $('#cart-body').html(res.cart_html);
                }
            }
        });
    }
}
</script>