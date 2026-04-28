<?php
class Admin extends Controller {
    private $adminModel;
    private $memberModel;
    private $planModel;
    private $trainerModel;
    private $attendanceModel;
    private $scheduleModel;

    public function __construct() {
        if(!isLoggedIn()) {
            header('location: ' . URLROOT . '/users/login');
        }
        $this->adminModel = $this->model('Dashboard');
        $this->memberModel = $this->model('Member');
        $this->planModel = $this->model('Plan');
        $this->trainerModel = $this->model('Trainer');
        $this->attendanceModel = $this->model('AttendanceModel');
        $this->scheduleModel = $this->model('Schedule');
    }

    // Default route — /admin redirects to dashboard
    public function index() {
        header('location: ' . URLROOT . '/admin/dashboard');
        exit;
    }

    public function dashboard() {
        $stats = $this->adminModel->getStats();
        $recentMembers = $this->adminModel->getRecentMembers();

        $data = [
            'stats' => $stats,
            'recent_members' => $recentMembers
        ];

        $this->view('admin/dashboard', $data);
    }

    // Members Management
    public function members() {
        $perPage   = 15;
        $page      = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $offset    = ($page - 1) * $perPage;
        $total     = $this->memberModel->getMembersCount();
        $totalPages = ceil($total / $perPage);

        $members = $this->memberModel->getMembersPaginated($perPage, $offset);
        $data = [
            'members'     => $members,
            'total'       => $total,
            'page'        => $page,
            'perPage'     => $perPage,
            'totalPages'  => $totalPages,
            'baseUrl'     => URLROOT . '/admin/members',
        ];
        $this->view('admin/members/index', $data);
    }

    public function members_add() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'member_id' => 'PG-' . rand(1000, 9999),
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'dob' => trim($_POST['dob']),
                'address' => trim($_POST['address']),
                'health_notes' => trim($_POST['health_notes']),
                'status' => 'Active'
            ];

            if($this->memberModel->addMember($data)) {
                header('location: ' . URLROOT . '/admin/members');
            } else {
                die('Something went wrong');
            }
        } else {
            $this->view('admin/members/add');
        }
    }

    public function members_edit($id) {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'dob' => trim($_POST['dob']),
                'address' => trim($_POST['address']),
                'health_notes' => trim($_POST['health_notes']),
                'status' => trim($_POST['status'])
            ];

            if($this->memberModel->updateMember($data)) {
                header('location: ' . URLROOT . '/admin/members');
            } else {
                die('Something went wrong');
            }
        } else {
            $member = $this->memberModel->getMemberById($id);
            $data = ['member' => $member];
            $this->view('admin/members/edit', $data);
        }
    }

    public function members_delete($id) {
        if($this->memberModel->deleteMember($id)) {
            header('location: ' . URLROOT . '/admin/members');
        } else {
            die('Something went wrong');
        }
    }

    // Plans Management
    public function plans() {
        $plans = $this->planModel->getPlans();
        $data = ['plans' => $plans];
        $this->view('admin/plans/index', $data);
    }

    public function plans_add() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description']),
                'duration_months' => trim($_POST['duration_months']),
                'amount' => trim($_POST['amount'])
            ];

            if($this->planModel->addPlan($data)) {
                header('location: ' . URLROOT . '/admin/plans');
            } else {
                die('Something went wrong');
            }
        } else {
            $this->view('admin/plans/add');
        }
    }

    public function plans_edit($id) {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description']),
                'duration_months' => trim($_POST['duration_months']),
                'amount' => trim($_POST['amount'])
            ];

            if($this->planModel->updatePlan($data)) {
                header('location: ' . URLROOT . '/admin/plans');
            } else {
                die('Something went wrong');
            }
        } else {
            $plan = $this->planModel->getPlanById($id);
            $data = ['plan' => $plan];
            $this->view('admin/plans/edit', $data);
        }
    }

    public function plans_delete($id) {
        if($this->planModel->deletePlan($id)) {
            header('location: ' . URLROOT . '/admin/plans');
        } else {
            die('Something went wrong');
        }
    }

    // Trainers Management
    public function trainers() {
        $perPage    = 10;
        $page       = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $offset     = ($page - 1) * $perPage;
        $total      = $this->trainerModel->getTrainersCount();
        $totalPages = ceil($total / $perPage);

        $trainers = $this->trainerModel->getTrainersPaginated($perPage, $offset);
        $data = [
            'trainers'    => $trainers,
            'total'       => $total,
            'page'        => $page,
            'perPage'     => $perPage,
            'totalPages'  => $totalPages,
            'baseUrl'     => URLROOT . '/admin/trainers',
        ];
        $this->view('admin/trainers/index', $data);
    }

    public function trainers_add() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'specialty' => trim($_POST['specialty']),
                'experience_years' => trim($_POST['experience_years']),
                'bio' => trim($_POST['bio'])
            ];

            if($this->trainerModel->addTrainer($data)) {
                header('location: ' . URLROOT . '/admin/trainers');
            } else {
                die('Something went wrong');
            }
        } else {
            $this->view('admin/trainers/add');
        }
    }

    public function trainers_edit($id) {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'specialty' => trim($_POST['specialty']),
                'experience_years' => trim($_POST['experience_years']),
                'bio' => trim($_POST['bio'])
            ];

            if($this->trainerModel->updateTrainer($data)) {
                header('location: ' . URLROOT . '/admin/trainers');
            } else {
                die('Something went wrong');
            }
        } else {
            $trainer = $this->trainerModel->getTrainerById($id);
            $data = ['trainer' => $trainer];
            $this->view('admin/trainers/edit', $data);
        }
    }

    public function trainers_delete($id) {
        if($this->trainerModel->deleteTrainer($id)) {
            header('location: ' . URLROOT . '/admin/trainers');
        } else {
            die('Something went wrong');
        }
    }

    // Attendance Management
    public function attendance() {
        $perPage    = 20;
        $page       = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $offset     = ($page - 1) * $perPage;
        $total      = $this->attendanceModel->getAttendanceCount();
        $totalPages = ceil($total / $perPage);

        $attendance = $this->attendanceModel->getAttendancePaginated($perPage, $offset);
        $data = [
            'attendance'  => $attendance,
            'total'       => $total,
            'page'        => $page,
            'perPage'     => $perPage,
            'totalPages'  => $totalPages,
            'baseUrl'     => URLROOT . '/admin/attendance',
        ];
        $this->view('admin/attendance/index', $data);
    }

    public function attendance_mark() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $member_id = trim($_POST['member_id']);
            
            $result = $this->attendanceModel->markAttendance($member_id);
            
            if($result['status'] == 'success') {
                flash('attendance_message', $result['message'], 'bg-green-100 text-green-700 px-4 py-3 rounded relative mb-4');
            } else {
                flash('attendance_message', $result['message'], 'bg-red-100 text-red-700 px-4 py-3 rounded relative mb-4');
            }
            header('location: ' . URLROOT . '/admin/attendance');
        } else {
            $data = [
                'today_count' => $this->attendanceModel->getTodayCount(),
            ];
            $this->view('admin/attendance/mark', $data);
        }
    }

    // Schedules Management
    public function schedules() {
        $schedules = $this->scheduleModel->getSchedules();
        $data = ['schedules' => $schedules];
        $this->view('admin/schedules/index', $data);
    }

    public function schedules_add() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'name' => trim($_POST['name']),
                'trainer_id' => trim($_POST['trainer_id']),
                'day' => trim($_POST['day']),
                'start_time' => trim($_POST['start_time']),
                'end_time' => trim($_POST['end_time']),
                'capacity' => trim($_POST['capacity'])
            ];

            if($this->scheduleModel->addSchedule($data)) {
                header('location: ' . URLROOT . '/admin/schedules');
            } else {
                die('Something went wrong');
            }
        } else {
            $trainers = $this->trainerModel->getTrainers();
            $data = ['trainers' => $trainers];
            $this->view('admin/schedules/add', $data);
        }
    }

    public function schedules_delete($id) {
        if($this->scheduleModel->deleteSchedule($id)) {
            header('location: ' . URLROOT . '/admin/schedules');
        } else {
            die('Something went wrong');
        }
    }

    // Basic Reports
    public function reports() {
        $stats = $this->adminModel->getStats();
        $data = ['stats' => $stats];
        $this->view('admin/reports/index', $data);
    }
}
