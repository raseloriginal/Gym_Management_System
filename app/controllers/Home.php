<?php
class Home extends Controller {
    private $trainerModel;
    private $planModel;

    public function __construct() {
        $this->trainerModel = $this->model('Trainer');
        $this->planModel = $this->model('Plan');
    }

    public function index() {
        $trainers = $this->trainerModel->getTrainers();
        $plans = $this->planModel->getPlans();

        $data = [
            'title' => 'Welcome to PowerGym',
            'trainers' => $trainers,
            'plans' => $plans
        ];

        $this->view('home/index', $data);
    }
}
