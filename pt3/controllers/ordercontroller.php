<?php

class OrderController extends Controller {
    private $model;
    private $staffModel;
    private $customerModel;

    public function __construct() {
        $this->model = $this->model("ordermodel");
        $this->staffModel = $this->model("staffmodel");
        $this->customerModel = $this->model("customermodel");
    }

    public function index() {
        $records = $this->model->readAll();
        $staffs = $this->staffModel->readAll();
        $customers = $this->customerModel->readAll();

        $this->view("orders", [
            "orders" => $records,
            "staffs" => $staffs,
            "customers" => $customers
        ]);
    }

    public function save() {
        $data = $_POST;
        $orderNum = $this->model->create($data);

        $this->index();
    }

    public function edit($id) {
        $anorder = $this->model->readById($id);

        if (!$anorder) {
            exit;
        }

        $this->view("orders", [
            "anorder" => $anorder,
            "orders" => $this->model->readAll(),
            "staffs" => $this->staffModel->readAll(),
            "customers" => $this->customerModel->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;
        $this->model->update($data);

        $this->index();
    }

    public function delete($id) {
        $anorder = $this->model->readById($id);

        if (!$anorder) {
            exit;
        }

        $this->model->delete($id);
        $this->index();
    }

    public function invoice($order_num) {
        $order = $this->model->readById($order_num);

        if (!$order) {
            exit;
        }

        $detailModel = $this->model("orderdetailmodel");
        $orderdetails = $detailModel->readByOrder($order_num);

        $this->view("invoice", [
            "order" => $order,
            "orderdetails" => $orderdetails
        ]);
    }
}

?>