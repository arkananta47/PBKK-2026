<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\CartItemModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CartController extends BaseController
{
    protected $cartModel;
    protected $cartItemModel;
    protected $productModel;

    public function __construct()
    {
        $this->cartModel = new CartModel();
        $this->cartItemModel = new CartItemModel();
        $this->productModel = new ProductModel();
    }

    private function getUserCart()
    {
        $userId = session()->get('user_id');

        $cart = $this->cartModel
            ->where('user_id', $userId)
            ->first();

        if (!$cart) {
            $cartId = $this->cartModel->insert([
                'user_id' => $userId
            ]);

            $cart = $this->cartModel->find($cartId);
        }

        return $cart;
    }

    public function index()
    {
        $cart = $this->getUserCart();

        $items = $this->cartItemModel
            ->select('cart_items.*, products.name, products.slug, products.price, products.stock, products.image')
            ->join('products', 'products.id = cart_items.product_id')
            ->where('cart_items.cart_id', $cart['id'])
            ->findAll();

        $total = 0;

        foreach ($items as &$item) {
            $item['subtotal'] = (float) $item['price'] * (int) $item['quantity'];
            $total += $item['subtotal'];
        }

        return view('customer/cart/index', [
            'title' => 'My Shopping Cart - ShopEase',
            'items' => $items,
            'total' => $total
        ]);
    }

    public function add()
    {
        $productId = $this->request->getPost('product_id');
        $quantity = (int) ($this->request->getPost('quantity') ?? 1);

        if (!ctype_digit((string) $productId) || (int) $productId < 1 || $quantity < 1) {
            return redirect()->back()->with('error', 'Invalid product or quantity.');
        }

        $product = $this->productModel
            ->select('products.*')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.id', (int) $productId)
            ->where('products.status', 'active')
            ->where('categories.is_active', 1)
            ->first();

        if (!$product) {
            return redirect()->back()->with('error', 'Product is unavailable.');
        }

        if ($quantity > (int) $product['stock']) {
            return redirect()->back()->with('error', 'Requested quantity exceeds available stock.');
        }

        $cart = $this->getUserCart();

        $existingItem = $this->cartItemModel
            ->where('cart_id', $cart['id'])
            ->where('product_id', $product['id'])
            ->first();

        $newQuantity = $quantity;

        if ($existingItem) {
            $newQuantity += (int) $existingItem['quantity'];
        }

        if ($newQuantity > (int) $product['stock']) {
            return redirect()->back()->with('error', 'Total quantity in cart exceeds available stock.');
        }

        if ($existingItem) {
            $this->cartItemModel->update($existingItem['id'], [
                'quantity' => $newQuantity
            ]);
        } else {
            $this->cartItemModel->insert([
                'cart_id' => $cart['id'],
                'product_id' => $product['id'],
                'quantity' => $quantity
            ]);
        }

        return redirect()->to('/cart')->with('success', 'Product added to cart.');
    }

    public function update($id)
    {
        $quantity = $this->request->getPost('quantity');

        if (!ctype_digit((string) $quantity) || (int) $quantity < 1) {
            return redirect()->to('/cart')->with('error', 'Quantity must be at least 1.');
        }

        $cart = $this->getUserCart();

        $item = $this->cartItemModel
            ->where('id', $id)
            ->where('cart_id', $cart['id'])
            ->first();

        if (!$item) {
            throw PageNotFoundException::forPageNotFound('Cart item not found.');
        }

        $product = $this->productModel->find($item['product_id']);

        if (!$product || $product['status'] !== 'active') {
            return redirect()->to('/cart')->with('error', 'This product is no longer available.');
        }

        if ((int) $quantity > (int) $product['stock']) {
            return redirect()->to('/cart')->with('error', 'Quantity exceeds available stock.');
        }

        $this->cartItemModel->update($id, [
            'quantity' => (int) $quantity
        ]);

        return redirect()->to('/cart')->with('success', 'Cart quantity updated.');
    }

    public function remove($id)
    {
        $cart = $this->getUserCart();

        $item = $this->cartItemModel
            ->where('id', $id)
            ->where('cart_id', $cart['id'])
            ->first();

        if (!$item) {
            throw PageNotFoundException::forPageNotFound('Cart item not found.');
        }

        $this->cartItemModel->delete($id);

        return redirect()->to('/cart')->with('success', 'Product removed from cart.');
    }
}
