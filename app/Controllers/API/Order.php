<?php

namespace App\Controllers\API;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class Order extends BaseController
{

    use ResponseTrait;
    private OrderModel $orderModel;
    private ProductModel $productModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->productModel = new ProductModel();
    }

    public function store()
    {
        $input = $this->request->getJSON(true);
        $rules = [
            'product_id' => 'required',
            'quantity' => 'required|greater_than[0]',
        ];
        if (!$this->validateData($input, $rules)) {
            return $this->respond([
                'status' => 'error',
                'message' => 'validation error',
                'date' => $this->validator->getErrors()
            ]);
        }

        $product = $this->productModel->where('id', $input['product_id'])->first();
        if (!$product) {
            return $this->respond([
                'status' => 'error',
                'message' => 'product not found',
            ], ResponseInterface::HTTP_NOT_FOUND);
        }
        if ($product['stock'] < $input['quantity']) {
            return $this->respond([
                'status' => 'error',
                'message' => "insufficient stock. Available {$product['stock']}, Requested {$input['quantity']}",
            ]);
        }

        $this->productModel->where('id', $input['product_id'])->set('stock',  $product['stock']-$input['quantity'])->update();

        $total = $product['price'] * $input['quantity'];

        $order = $this->orderModel->save([
            'product_id' => $input['product_id'],
            'quantity' => $input['quantity'],
            'total' => $total,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->respond([
            'status' => 'success',
            'message' => 'order created successfully',
            'data' => [
                'product_id' => $input['product_id'],
                'quantity' => $input['quantity'],
                'total' => $total,
            ]
        ]);
    }
}
