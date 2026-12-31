
<?php

class OrderController extends Controller {
    private $model;
    private $staffModel;
    private $customerModel;

    public function __construct() {
        $this->model = $this->model("ordermodel");
        $this->staffModel = $this->model("staffmodel");
        $this->customerModel = $this->model("customermodel");

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    public function index() {
        $records = $this->model->readAll();
        $staffs = $this->staffModel->readAll();
        $customers = $this->customerModel->readAll();

        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("orders", [
            "orders" => $records,
            "staffs" => $staffs,
            "customers" => $customers,
            "flash" => $flash
        ]);
    }

    public function save() {
        $data = $_POST;
        $orderNum = $this->model->create($data);
        $this->flash('Order created successfully.', 'success');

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
        $this->flash('Order updated successfully.', 'success');

        $this->index();
    }

    public function delete($id) {
        $anorder = $this->model->readById($id);

        if (!$anorder) {
            exit;
        }

        $this->model->delete($id);
        $this->flash('Order deleted successfully.', 'danger');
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
