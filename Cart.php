<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart extends CI_Controller {

    public function index() {
        $data['products'] = $this->db->get_where('products', ['status' => 1])->result_array();
        
        $mainpage = $this->load->view('mainpage', [
             "css"     => $this->load->view('layout/header', array(), true),
             "header"  => $this->load->view('include/css', array(), true),
             "content" => $this->load->view('products/index', $data, true),
             "footer"  => $this->load->view('layout/footer', array(), true),
             "js"      => $this->load->view('include/js', array(), true)
        ], true);

        echo $mainpage;	
    }

    public function add_item() {
        if (!$this->input->is_ajax_request()) { show_404(); return; }

        $id    = $this->input->post('id', TRUE);
        $name  = $this->input->post('name', TRUE);
        $price = $this->input->post('price', TRUE);

        $cart = $this->session->userdata('my_cart') ?? [];

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += 1;
        } else {
            $cart[$id] = ['id' => $id, 'name' => $name, 'price' => $price, 'qty' => 1];
        }

        $this->session->set_userdata('my_cart', $cart);
        $this->_send_response($cart);
    }

    public function remove_item() {
	    $id = $this->input->post('id');
	    $cart = $this->session->userdata('my_cart') ?? [];

	    if (isset($cart[$id])) {
	        if ($cart[$id]['qty'] > 1) {
	            $cart[$id]['qty'] -= 1;
	        } else {
	            unset($cart[$id]);
	        }
	        
	        $this->session->set_userdata('my_cart', $cart);
	    }
	    
	    $this->_send_response($cart);
	}
     

    private function _send_response($cart) {
        $html = '';
        $total_items = 0;
        $grand_total = 0;

        if (!empty($cart)) {
            foreach ($cart as $item) {
                $subtotal = $item['price'] * $item['qty'];
                $total_items += $item['qty'];
                $grand_total += $subtotal;

                $html .= "<tr>
                    <td class='px-4 align-middle'>
                        <span class='font-weight-bold'>{$item['name']}</span>
                    </td>
                    <td class='text-center align-middle'>
                        <div class='btn-group btn-group-sm border rounded-pill overflow-hidden'>
                            <button onclick='removeItem({$item['id']})' class='btn btn-light border-0'><i class='fas fa-minus text-danger'></i></button>
                            <span class='btn btn-light border-0 disabled font-weight-bold'>{$item['qty']}</span>
                            <button onclick='directAdd({$item['id']}, \"{$item['name']}\", {$item['price']})' class='btn btn-light border-0'><i class='fas fa-plus text-success'></i></button>
                        </div>
                    </td>
                    <td class='text-right px-4 align-middle font-weight-bold'>₹".number_format($subtotal)."</td>
                    <td class='align-middle text-center'>
                         <a href='javascript:void(0)' onclick='fullDelete({$item['id']})' class='text-muted'><i class='fas fa-trash-alt'></i></a>
                    </td>
                </tr>";
            }
            $html .= "<tr class='bg-light'><td colspan='2' class='px-4 py-3'><strong>Total Amount</strong></td><td class='text-right px-4 py-3 text-primary'><strong>₹".number_format($grand_total)."</strong></td><td></td></tr>";
        } else {
            $html = "<tr><td colspan='4' class='text-center py-5 text-muted'>Your cart is empty</td></tr>";
        }

        echo json_encode(['status' => 'success', 'count' => $total_items, 'cart_html' => $html]);
    } 

    public function full_delete() {
        $id = $this->input->post('id');
        $cart = $this->session->userdata('my_cart') ?? [];

        if (isset($cart[$id])) {
            unset($cart[$id]); 
            $this->session->set_userdata('my_cart', $cart);
        }

        $this->_send_response($cart);
    }
    private function _send_response_old($cart) {
        $html = '';
        $total_items = 0;
        $grand_total = 0;

        if (!empty($cart)) {
            foreach ($cart as $item) {
                $subtotal = $item['price'] * $item['qty'];
                $total_items += $item['qty'];
                $grand_total += $subtotal;

                $html .= "<tr>
			            <td>{$item['name']}</td>
			            <td>{$item['qty']}</td>
			            <td>₹".number_format($subtotal)."</td>
			            <td>
			                <button type='button' onclick='removeItem({$item['id']})' class='btn btn-warning btn-sm' title='Remove 1'>-</button>
			            </td>
			          </tr>";
            }
            $html .= "<tr class='table-info'><td colspan='2'>Total</td><td colspan='2'>₹".number_format($grand_total)."</td></tr>";
        } else {
            $html = "<tr><td colspan='4' class='text-center'>Cart is empty</td></tr>";
        }

        echo json_encode([
            'status' => 'success',
            'count'  => $total_items,
            'cart_html' => $html
        ]);
    }
}