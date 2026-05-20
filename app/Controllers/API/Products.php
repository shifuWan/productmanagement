<?php

namespace App\Controllers\API;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class Products extends BaseController
{
    use ResponseTrait;

    private ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index(): ResponseInterface
    {
        $page = max(1, (int)($this->request->getGet('page')));
        $limit = min((max((int)($this->request->getGet('limit')), 10)), 100);
        $sort = $this->request->getGet('sort');

        if (!in_array($sort, ['asc', 'desc'])) {
            $sort = 'asc';
        }

        $products = $this->productModel->orderBy('price', $sort)->paginate($limit, 'default', $page);
        $pagination = $this->productModel->pager;

        return $this->respond([
            'status' => 'success',
            'data' => $products,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $pagination->getTotal(),
                'total_page' => $pagination->getPageCount()
            ],
        ]);
    }

    public function store(): ResponseInterface
    {
        $input = $this->request->getJSON(true);
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'price' => 'required|greater_than[0]',
            'stock' => 'required|greater_than_equal_to[0]'
        ];

        if (!$this->validateData($input, $rules)) {
            return $this->respond([
                'status' => 'error',
                'message' => 'validation error',
                'data' => $this->validator->getErrors()
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        $this->productModel->save($this->validator->getValidated());

        return $this->respond([
            'status' => 'success',
            'message' => 'product successfully created',
        ], ResponseInterface::HTTP_CREATED);
    }

    public function show(int $id): ResponseInterface
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return $this->respond([
                'status' => 'error',
                'message' => 'product not found',
                'data' => []
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }
        return $this->respond([
            'status' => 'success',
            'message' => 'product successfully retrieved',
            'data' => $product,
        ]);
    }

    public function update(int $id): ResponseInterface
    {
        $input = $this->request->getJSON(true);
        $product = $this->productModel->find($id);
        if (!$product) {
            return $this->respond([
                'status' => 'error',
                'message' => 'product not found',
                'data' => []
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'price' => 'required|greater_than[0]',
            'stock' => 'required|greater_than_equal_to[0]'
        ];
        if (!$this->validateData($input, $rules)) {
            return $this->respond([
                'status' => 'error',
                'message' => 'validation error',
                'data' => $this->validator->getErrors()
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        $this->productModel->update($id, $this->validator->getValidated());

        return $this->respond([
            'status' => 'success',
            'message' => 'product successfully updated',
        ]);
    }

    public function destroy(int $id): ResponseInterface
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return $this->respond([
                'status' => 'error',
                'message' => 'product not found',
                'data' => []
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }
        $this->productModel->delete($id);
        return $this->respond([
            'status' => 'success',
            'message' => 'product successfully deleted',
        ]);
    }
}
