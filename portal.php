<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
$user = require_auth();
$role = (string) ($user['role'] ?? 'member');
$view = (string) ($_GET['view'] ?? '');
$action = (string) ($_GET['action'] ?? '');

$modules = [
    'members' => ['roles' => ['admin', 'staff'], 'title' => 'Members', 'description' => 'Manage gym members and their information.', 'list' => 'Members list', 'columns' => ['Member Name', 'Contact', 'Membership', 'Status'], 'add' => 'Register Member'],
    'membership' => ['roles' => ['admin', 'staff'], 'title' => 'Membership', 'description' => 'Manage membership plans and member subscriptions.', 'list' => 'Membership list', 'columns' => [], 'add' => 'Add Plan'],
    'payments' => ['roles' => ['admin', 'staff'], 'title' => 'Payments', 'description' => 'Track member payments and payment status.', 'list' => 'Payments list', 'columns' => ['Member', 'Payment Date', 'Method', 'Amount (₱)', 'Status'], 'add' => 'Record Payment'],
    'attendance' => ['roles' => ['admin', 'staff'], 'title' => 'Attendance', 'description' => 'Monitor member check-ins and attendance history.', 'list' => 'Attendance list', 'columns' => ['Member', 'Date', 'Check-in', 'Check-out', 'Status'], 'add' => 'Record Attendance'],
    'workouts' => ['roles' => ['admin', 'staff'], 'title' => 'Workout Plans', 'description' => 'Create and manage workout plans for members.', 'list' => 'Workout Plans list', 'columns' => ['Plan Name', 'Target', 'Duration', 'Assigned Members', 'Status'], 'add' => 'Create Plan'],
    'goals' => ['roles' => ['admin', 'member'], 'title' => 'Fitness Goals', 'description' => 'Track personal fitness goals and progress.', 'list' => 'Fitness Goals list', 'columns' => ['Goal', 'Target', 'Target Date', 'Progress', 'Status'], 'add' => 'Add Goal'],
    'progress' => ['roles' => ['admin', 'member'], 'title' => 'Fitness Progress', 'description' => 'Track weight changes by day.', 'list' => 'Weight Progress', 'columns' => ['Day', 'Weight'], 'add' => 'Add Weight'],
    'food' => ['roles' => ['admin', 'member'], 'title' => 'Food Recommendations', 'description' => 'Explore food suggestions for fitness goals.', 'list' => 'Food Recommendations list', 'columns' => ['Recommendation', 'Category', 'Suggested For', 'Description', 'Status'], 'add' => 'Add Recommendation'],
    'shop' => ['roles' => ['admin', 'staff', 'member'], 'title' => 'Shop', 'description' => 'Browse gym products and equipment.', 'list' => 'Products', 'columns' => ['Photo', 'Product', 'Price (₱)', 'Stock', 'Status'], 'add' => 'Add Product'],
    'reports' => ['roles' => ['admin'], 'title' => 'Reports', 'description' => 'Review gym performance and operational summaries.', 'list' => 'Report preview', 'columns' => []],
    'staff' => ['roles' => ['admin'], 'title' => 'Staff Management', 'description' => 'Manage gym staff accounts and access roles.', 'list' => 'Staff Management list', 'columns' => ['Staff Name', 'Email Address', 'Role', 'Status'], 'add' => 'Add Staff'],
    'profile' => ['roles' => ['member'], 'title' => 'My Profile', 'description' => 'View your personal account information.', 'list' => 'Profile details', 'columns' => []],
    'my-membership' => ['roles' => ['member'], 'title' => 'My Membership', 'description' => 'View your current membership details.', 'list' => 'My Membership list', 'columns' => ['Plan', 'Start Date', 'End Date', 'Price (₱)', 'Status']],
    'my-payments' => ['roles' => ['member'], 'title' => 'My Payments', 'description' => 'Review your payment history.', 'list' => 'My Payments list', 'columns' => ['Payment Date', 'Description', 'Method', 'Amount (₱)', 'Status']],
    'my-attendance' => ['roles' => ['member'], 'title' => 'My Attendance', 'description' => 'Review your gym visit history.', 'list' => 'My Attendance list', 'columns' => ['Day', 'Check-in', 'Check-out', 'Status']],
    'my-workouts' => ['roles' => ['member'], 'title' => 'My Workout Plans', 'description' => 'Create and follow your personal workout plans.', 'list' => 'My Workout Plans list', 'columns' => ['Workout', 'Focus', 'Schedule', 'Duration', 'Status'], 'add' => 'Add Workout Plan'],
];

if (!isset($modules[$view]) || !in_array($role, $modules[$view]['roles'], true)) {
    redirect('index.php');
}

$module = $modules[$view];
$pageTitle = $module['title'];
$activePage = match ($view) {
    'my-membership' => 'my-membership',
    'my-payments' => 'my-payments',
    'my-attendance' => 'my-attendance',
    'my-workouts' => 'my-workouts',
    default => $view,
};
$rows = [];
$progressRows = [];
$searchTerm = trim((string) ($_GET['q'] ?? ''));
$dataReady = true;
$memberOptions = [];
$planOptions = [];
$productOptions = [];
$selectedMember = 0;
$reportCounts = [];

try {
    $connection = db();
    $memberOptions = $connection->query("SELECT id, name FROM users WHERE role = 'member' ORDER BY name")->fetchAll();
    $planOptions = $connection->query("SELECT id, plan_name, duration, price FROM membership_plans WHERE status = 'Active' ORDER BY plan_name")->fetchAll();
    $productOptions = $connection->query("SELECT id, product_name, price, stock_quantity FROM shop_products WHERE status = 'Active' AND stock_quantity > 0 ORDER BY product_name")->fetchAll();

    if ($view === 'members') {
        $sql = "SELECT u.id, u.name, u.phone, u.email, (SELECT p.plan_name FROM member_memberships mm JOIN membership_plans p ON p.id = mm.plan_id WHERE mm.member_id = u.id ORDER BY mm.id DESC LIMIT 1) AS membership_name FROM users u WHERE u.role = 'member'";
        $params = [];
        if ($searchTerm !== '') {
            $sql .= ' AND (u.name LIKE :search_name OR u.email LIKE :search_email OR u.phone LIKE :search_phone)';
            $params = ['search_name' => '%' . $searchTerm . '%', 'search_email' => '%' . $searchTerm . '%', 'search_phone' => '%' . $searchTerm . '%'];
        }
        $sql .= ' ORDER BY u.created_at DESC, u.id DESC';
        $query = $connection->prepare($sql);
        $query->execute($params);
        foreach ($query->fetchAll() as $record) {
            $rows[] = [(string) $record['name'], (string) (($record['phone'] ?? '') !== '' ? $record['phone'] : ($record['email'] ?? '—')), (string) ($record['membership_name'] ?? '—'), 'Active'];
        }
    } elseif ($view === 'staff') {
        $query = $connection->prepare("SELECT name, email, role FROM users WHERE role = 'staff' AND (name LIKE :search_name OR email LIKE :search_email) ORDER BY name");
        $needle = '%' . $searchTerm . '%';
        $query->execute(['search_name' => $needle, 'search_email' => $needle]);
        foreach ($query->fetchAll() as $record) {
            $rows[] = [(string) $record['name'], (string) ($record['email'] ?? '—'), ucfirst((string) $record['role']), 'Active'];
        }
    } elseif ($view === 'membership' && $role === 'admin') {
        $query = $connection->prepare("SELECT p.plan_name, p.duration, p.price, COUNT(mm.id) AS member_count, p.status FROM membership_plans p LEFT JOIN member_memberships mm ON mm.plan_id = p.id AND mm.status = 'Active' WHERE p.plan_name LIKE :search GROUP BY p.id ORDER BY p.created_at DESC");
        $query->execute(['search' => '%' . $searchTerm . '%']);
        foreach ($query->fetchAll() as $record) {
            $rows[] = [(string) $record['plan_name'], (string) $record['duration'], '₱' . number_format((float) $record['price'], 2), (string) $record['member_count'], (string) $record['status']];
        }
        $module['columns'] = ['Plan', 'Duration', 'Price (₱)', 'Members', 'Status'];
    } elseif (in_array($view, ['membership', 'my-membership'], true)) {
        $sql = 'SELECT u.name, p.plan_name, mm.start_date, mm.end_date, mm.price, mm.status FROM member_memberships mm JOIN users u ON u.id = mm.member_id JOIN membership_plans p ON p.id = mm.plan_id';
        $params = [];
        if ($view === 'my-membership') {
            $sql .= ' WHERE mm.member_id = :member_id';
            $params['member_id'] = $user['id'];
        } elseif ($searchTerm !== '') {
            $sql .= ' WHERE (u.name LIKE :search_name OR p.plan_name LIKE :search_plan)';
            $params['search_name'] = '%' . $searchTerm . '%';
            $params['search_plan'] = '%' . $searchTerm . '%';
        }
        $sql .= ' ORDER BY mm.start_date DESC';
        $query = $connection->prepare($sql);
        $query->execute($params);
        foreach ($query->fetchAll() as $record) {
            $rows[] = $view === 'my-membership'
                ? [(string) $record['plan_name'], (string) $record['start_date'], (string) $record['end_date'], '₱' . number_format((float) $record['price'], 2), (string) $record['status']]
                : [(string) $record['name'], (string) $record['plan_name'], (string) $record['start_date'], (string) $record['end_date'], (string) $record['status']];
        }
        if ($view === 'membership') {
            $module['columns'] = ['Member', 'Plan', 'Start Date', 'End Date', 'Status'];
            $module['add'] = 'Add Membership';
        }
    } elseif (in_array($view, ['payments', 'my-payments'], true)) {
        $sql = 'SELECT u.name, p.payment_date, p.method, p.amount, p.status FROM payments p JOIN users u ON u.id = p.member_id';
        $params = [];
        if ($view === 'my-payments') {
            $sql .= ' WHERE p.member_id = :member_id';
            $params['member_id'] = $user['id'];
        } elseif ($searchTerm !== '') {
            $sql .= ' WHERE (u.name LIKE :search_name OR p.method LIKE :search_method)';
            $params['search_name'] = '%' . $searchTerm . '%';
            $params['search_method'] = '%' . $searchTerm . '%';
        }
        $sql .= ' ORDER BY p.payment_date DESC, p.id DESC';
        $query = $connection->prepare($sql);
        $query->execute($params);
        foreach ($query->fetchAll() as $record) {
            $rows[] = $view === 'my-payments'
                ? [(string) $record['payment_date'], 'Membership payment', (string) $record['method'], '₱' . number_format((float) $record['amount'], 2), (string) $record['status']]
                : [(string) $record['name'], (string) $record['payment_date'], (string) $record['method'], '₱' . number_format((float) $record['amount'], 2), (string) $record['status']];
        }
    } elseif (in_array($view, ['attendance', 'my-attendance'], true)) {
        $sql = 'SELECT u.name, a.attendance_date, a.check_in, a.check_out, a.status FROM attendance a JOIN users u ON u.id = a.member_id';
        $params = [];
        if ($view === 'my-attendance') {
            $sql .= ' WHERE a.member_id = :member_id';
            $params['member_id'] = $user['id'];
        } elseif ($searchTerm !== '') {
            $sql .= ' WHERE u.name LIKE :search_name';
            $params['search_name'] = '%' . $searchTerm . '%';
        }
        $sql .= ' ORDER BY a.attendance_date DESC, a.check_in DESC';
        $query = $connection->prepare($sql);
        $query->execute($params);
        foreach ($query->fetchAll() as $record) {
            $checkIn = date('g:i A', strtotime((string) $record['check_in']));
            $checkOut = $record['check_out'] !== null ? date('g:i A', strtotime((string) $record['check_out'])) : '—';
            $rows[] = $view === 'my-attendance'
                ? [(string) $record['attendance_date'], $checkIn, $checkOut, (string) $record['status']]
                : [(string) $record['name'], (string) $record['attendance_date'], $checkIn, $checkOut, (string) $record['status']];
        }
    } elseif (in_array($view, ['workouts', 'my-workouts'], true)) {
        if ($view === 'my-workouts') {
            $query = $connection->prepare('SELECT w.plan_name, w.target, w.schedule, w.duration, mw.status FROM member_workout_plans mw JOIN workout_plans w ON w.id = mw.workout_plan_id WHERE mw.member_id = :member_id ORDER BY mw.assigned_at DESC');
            $query->execute(['member_id' => $user['id']]);
            foreach ($query->fetchAll() as $record) {
                $rows[] = [(string) $record['plan_name'], (string) $record['target'], (string) ($record['schedule'] ?? '—'), (string) $record['duration'], (string) $record['status']];
            }
        } else {
            $query = $connection->prepare('SELECT w.id, w.plan_name, w.target, w.duration, w.status, COUNT(mw.id) AS assigned_count FROM workout_plans w LEFT JOIN member_workout_plans mw ON mw.workout_plan_id = w.id WHERE w.plan_name LIKE :search GROUP BY w.id ORDER BY w.created_at DESC');
            $query->execute(['search' => '%' . $searchTerm . '%']);
            foreach ($query->fetchAll() as $record) {
                $rows[] = [(string) $record['plan_name'], (string) $record['target'], (string) $record['duration'], (string) $record['assigned_count'], (string) $record['status']];
            }
        }
    } elseif ($view === 'goals') {
        $sql = 'SELECT u.name, g.goal_name, g.target, g.target_date, g.progress_percent, g.status FROM fitness_goals g JOIN users u ON u.id = g.member_id';
        $params = [];
        if ($role === 'member') {
            $sql .= ' WHERE g.member_id = :member_id';
            $params['member_id'] = $user['id'];
        } elseif ($searchTerm !== '') {
            $sql .= ' WHERE (u.name LIKE :search_name OR g.goal_name LIKE :search_goal)';
            $params['search_name'] = '%' . $searchTerm . '%';
            $params['search_goal'] = '%' . $searchTerm . '%';
        }
        $sql .= ' ORDER BY g.target_date';
        $query = $connection->prepare($sql);
        $query->execute($params);
        foreach ($query->fetchAll() as $record) {
            $rows[] = $role === 'admin'
                ? [(string) $record['name'], (string) $record['goal_name'], (string) $record['target'], (string) $record['target_date'], (int) $record['progress_percent'] . '%', (string) $record['status']]
                : [(string) $record['goal_name'], (string) $record['target'], (string) $record['target_date'], (int) $record['progress_percent'] . '%', (string) $record['status']];
        }
        if ($role === 'admin') {
            $module['columns'] = ['Member', 'Goal', 'Target', 'Target Date', 'Progress', 'Status'];
        }
    } elseif ($view === 'progress') {
        $selectedMember = $role === 'member' ? (int) $user['id'] : (int) ($_GET['member_id'] ?? 0);
        if ($selectedMember > 0) {
            $query = $connection->prepare("SELECT u.name, f.recorded_on, f.weight_kg FROM fitness_progress f JOIN users u ON u.id = f.member_id WHERE f.member_id = :member_id AND u.role = 'member' ORDER BY f.recorded_on ASC, f.id ASC");
            $query->execute(['member_id' => $selectedMember]);
            foreach ($query->fetchAll() as $record) {
                $progressRows[] = ['name' => (string) $record['name'], 'day' => (string) $record['recorded_on'], 'weight' => (float) $record['weight_kg']];
            }
        }
        foreach ($progressRows as $record) {
            $rows[] = $role === 'admin'
                ? [$record['name'], $record['day'], number_format($record['weight'], 1) . ' kg']
                : [$record['day'], number_format($record['weight'], 1) . ' kg'];
        }
        $module['columns'] = $role === 'admin' ? ['Member', 'Day', 'Weight'] : ['Day', 'Weight'];
    } elseif ($view === 'food') {
        $query = $connection->prepare("SELECT title, category, goal, description, status FROM food_recommendations WHERE title LIKE :search AND status = 'Active' ORDER BY created_at DESC");
        $query->execute(['search' => '%' . $searchTerm . '%']);
        foreach ($query->fetchAll() as $record) {
            $rows[] = [(string) $record['title'], (string) $record['category'], (string) $record['goal'], (string) $record['description'], (string) $record['status']];
        }
    } elseif ($view === 'shop') {
        $query = $connection->query("SELECT product_name, price, stock_quantity, status, image_path FROM shop_products WHERE status = 'Active' ORDER BY product_name");
        foreach ($query->fetchAll() as $record) {
            $rows[] = [(string) ($record['image_path'] ?? ''), (string) $record['product_name'], '₱' . number_format((float) $record['price'], 2), (string) $record['stock_quantity'], (string) $record['status']];
        }
    } elseif ($view === 'reports') {
        $reportCounts = [
            'members' => (int) $connection->query("SELECT COUNT(*) FROM users WHERE role = 'member'")->fetchColumn(),
            'payments' => (float) $connection->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'Paid'")->fetchColumn(),
            'attendance' => (int) $connection->query('SELECT COUNT(*) FROM attendance WHERE attendance_date = CURDATE()')->fetchColumn(),
            'shop' => (int) $connection->query("SELECT COALESCE(SUM(quantity), 0) FROM shop_sales WHERE sold_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')")->fetchColumn(),
        ];
    }
} catch (Throwable $exception) {
    $dataReady = false;
}

$formFields = [];
$formTitle = (string) ($module['add'] ?? 'Add Record');
if ($view === 'members' && $action === 'add') {
    $formFields = [
        ['name' => 'name', 'label' => 'Full Name', 'type' => 'text', 'required' => true],
        ['name' => 'email', 'label' => 'Email Address', 'type' => 'email', 'required' => true],
        ...($role === 'admin' ? [['name' => 'plan_id', 'label' => 'Membership Plan', 'type' => 'plan-select', 'required' => true]] : []),
        ['name' => 'phone', 'label' => 'Phone Number', 'type' => 'tel'],
        ['name' => 'password', 'label' => 'Temporary Password', 'type' => 'password', 'required' => true],
    ];
} elseif ($view === 'staff' && $action === 'add') {
    $formFields = [
        ['name' => 'name', 'label' => 'Full Name', 'type' => 'text', 'required' => true],
        ['name' => 'email', 'label' => 'Email Address', 'type' => 'email', 'required' => true],
        ['name' => 'password', 'label' => 'Temporary Password', 'type' => 'password', 'required' => true],
    ];
} elseif ($view === 'membership' && $action === 'add' && $role === 'admin') {
    $formTitle = 'Add Membership Plan';
    $formFields = [
        ['name' => 'plan_name', 'label' => 'Plan Name', 'type' => 'text', 'required' => true],
        ['name' => 'duration', 'label' => 'Duration', 'type' => 'select', 'options' => ['Monthly', 'Quarterly', 'Annual'], 'required' => true],
        ['name' => 'price', 'label' => 'Price (₱)', 'type' => 'number', 'min' => '0.01', 'step' => '0.01', 'required' => true],
    ];
} elseif ($view === 'membership' && $action === 'assign') {
    $formTitle = 'Add / Renew Membership';
    $formFields = [
        ['name' => 'member_id', 'label' => 'Member', 'type' => 'member-select', 'required' => true],
        ['name' => 'plan_id', 'label' => 'Membership Plan', 'type' => 'plan-select', 'required' => true],
        ['name' => 'start_date', 'label' => 'Start Date', 'type' => 'date', 'value' => date('Y-m-d'), 'required' => true],
    ];
} elseif ($view === 'membership' && $action === 'add') {
    $formTitle = 'Add Membership';
    $formFields = [
        ['name' => 'member_id', 'label' => 'Member', 'type' => 'member-select', 'required' => true],
        ['name' => 'plan_id', 'label' => 'Plan', 'type' => 'plan-select', 'required' => true],
        ['name' => 'start_date', 'label' => 'Start Date', 'type' => 'date', 'value' => date('Y-m-d'), 'required' => true],
    ];
} elseif ($view === 'payments' && $action === 'add') {
    $formFields = [
        ['name' => 'member_id', 'label' => 'Member', 'type' => 'member-select', 'required' => true],
        ['name' => 'payment_date', 'label' => 'Payment Date', 'type' => 'date', 'value' => date('Y-m-d'), 'required' => true],
        ['name' => 'method', 'label' => 'Payment Method', 'type' => 'select', 'options' => ['Cash', 'GCash', 'Card', 'Bank Transfer'], 'required' => true],
        ['name' => 'amount', 'label' => 'Amount (₱)', 'type' => 'number', 'min' => '0.01', 'step' => '0.01', 'required' => true],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Paid', 'Pending'], 'required' => true],
    ];
} elseif ($view === 'attendance' && $action === 'add') {
    $formFields = [
        ['name' => 'member_id', 'label' => 'Member', 'type' => 'member-select', 'required' => true],
        ['name' => 'attendance_date', 'label' => 'Date', 'type' => 'date', 'value' => date('Y-m-d'), 'required' => true],
        ['name' => 'check_in', 'label' => 'Check-in', 'type' => 'time', 'value' => date('H:i'), 'required' => true],
        ['name' => 'check_out', 'label' => 'Check-out', 'type' => 'time'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Present', 'Absent'], 'required' => true],
    ];
} elseif ($view === 'workouts' && $action === 'add') {
    $formTitle = 'Create Workout Plan';
    $formFields = [
        ['name' => 'plan_name', 'label' => 'Plan Name', 'type' => 'text', 'required' => true],
        ['name' => 'target', 'label' => 'Target', 'type' => 'text', 'required' => true],
        ['name' => 'duration', 'label' => 'Duration', 'type' => 'text', 'placeholder' => '4 weeks', 'required' => true],
        ['name' => 'member_id', 'label' => 'Assign to Member (optional)', 'type' => 'member-select'],
    ];
} elseif ($view === 'my-workouts' && $action === 'add' && $role === 'member') {
    $formTitle = 'Add Workout Plan';
    $formFields = [
        ['name' => 'plan_name', 'label' => 'Workout Plan Name', 'type' => 'text', 'required' => true],
        ['name' => 'target', 'label' => 'Focus', 'type' => 'text', 'placeholder' => 'Strength, cardio, flexibility…', 'required' => true],
        ['name' => 'schedule', 'label' => 'Schedule', 'type' => 'text', 'placeholder' => 'Mon / Wed / Fri', 'required' => true],
        ['name' => 'duration', 'label' => 'Duration', 'type' => 'text', 'placeholder' => '4 weeks', 'required' => true],
    ];
} elseif ($view === 'goals' && $action === 'add') {
    $formFields = [
        ...($role === 'admin' ? [['name' => 'member_id', 'label' => 'Member', 'type' => 'member-select', 'required' => true]] : []),
        ['name' => 'goal_name', 'label' => 'Goal', 'type' => 'text', 'required' => true],
        ['name' => 'target', 'label' => 'Target', 'type' => 'text', 'placeholder' => 'Lose 5 kg', 'required' => true],
        ['name' => 'target_date', 'label' => 'Target Date', 'type' => 'date', 'required' => true],
    ];
} elseif ($view === 'progress' && $action === 'add') {
    $formTitle = 'Add Weight Check-in';
    $formFields = [
        ...($role === 'admin' ? [['name' => 'member_id', 'label' => 'Member', 'type' => 'member-select', 'required' => true]] : []),
        ['name' => 'recorded_on', 'label' => 'Day', 'type' => 'date', 'value' => date('Y-m-d'), 'required' => true],
        ['name' => 'weight_kg', 'label' => 'Weight (kg)', 'type' => 'number', 'min' => '25', 'max' => '400', 'step' => '0.1', 'required' => true],
    ];
} elseif ($view === 'food' && $action === 'add' && $role === 'admin') {
    $formTitle = 'Add Food Recommendation';
    $formFields = [
        ['name' => 'title', 'label' => 'Recommendation', 'type' => 'text', 'required' => true],
        ['name' => 'category', 'label' => 'Category', 'type' => 'text', 'required' => true],
        ['name' => 'goal', 'label' => 'Suggested For', 'type' => 'text', 'required' => true],
        ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'required' => true],
    ];
} elseif ($view === 'shop' && $action === 'add' && in_array($role, ['admin', 'staff'], true)) {
    if ($role === 'staff') {
        $formTitle = 'Record Shop Sale';
        $formFields = [
            ['name' => 'product_id', 'label' => 'Product', 'type' => 'product-select', 'required' => true],
            ['name' => 'quantity', 'label' => 'Quantity', 'type' => 'number', 'min' => '1', 'step' => '1', 'required' => true],
            ['name' => 'sold_at', 'label' => 'Sale Date', 'type' => 'date', 'value' => date('Y-m-d'), 'required' => true],
            ['name' => 'member_id', 'label' => 'Member (optional)', 'type' => 'member-select'],
        ];
    } else {
        $formTitle = 'Add Product';
        $formFields = [
            ['name' => 'product_name', 'label' => 'Product Name', 'type' => 'text', 'required' => true],
            ['name' => 'price', 'label' => 'Price (₱)', 'type' => 'number', 'min' => '0.01', 'step' => '0.01', 'required' => true],
            ['name' => 'stock_quantity', 'label' => 'Stock Quantity', 'type' => 'number', 'min' => '0', 'step' => '1', 'required' => true],
            ['name' => 'product_image', 'label' => 'Product Photo (optional)', 'type' => 'file', 'accept' => 'image/png,image/jpeg,image/webp,image/gif'],
        ];
    }
}

$isAddForm = in_array($action, ['add', 'assign'], true) && $formFields !== [];
if ($view === 'membership' && $role === 'staff') {
    $module['add'] = 'Add/Renew Membership';
}
if ($view === 'shop' && $role === 'staff') {
    $module['add'] = 'Record Sale';
}
if ($view === 'food' && $role !== 'admin') {
    unset($module['add']);
}
if ($view === 'shop' && $role === 'member') {
    unset($module['add']);
}
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading module-heading">
    <div>
        <h1><?= $isAddForm ? escape($formTitle) : escape($module['title']) ?></h1>
        <p><?= $isAddForm ? 'Fill in the details below.' : escape($module['description']) ?></p>
    </div>
    <?php if (!$isAddForm && isset($module['add'])): ?>
        <?php if ($view === 'membership' && $role === 'admin'): ?><a class="button button-secondary button-heading" href="portal.php?view=membership&amp;action=assign">+ Add/Renew Membership</a><?php endif; ?>
        <a class="button button-primary button-heading" href="portal.php?view=<?= escape($view) ?>&amp;action=<?= $view === 'membership' && $role === 'staff' ? 'assign' : 'add' ?>">+ <?= escape($module['add']) ?></a>
    <?php endif; ?>
</section>

<?php if (!$dataReady): ?>
    <div class="flash flash-error" role="alert">Could not load this section. Import the latest schema.sql in phpMyAdmin.</div>
<?php endif; ?>

<?php if ($isAddForm): ?>
    <section class="panel entry-panel">
        <h2>Details</h2>
        <?php if (in_array($view, ['membership', 'payments', 'attendance', 'workouts', 'goals', 'progress'], true) && $memberOptions === [] && $role !== 'member'): ?>
            <div class="flash flash-error">Register a member before adding this record.</div>
        <?php endif; ?>
        <?php if ($view === 'members' && $role === 'admin' && $planOptions === []): ?>
            <div class="flash flash-error">Add an active monthly, quarterly, or annual membership plan before registering a member. <a href="portal.php?view=membership&amp;action=add">Add a plan</a></div>
        <?php endif; ?>
        <?php if ($view === 'membership' && $role === 'staff' && $planOptions === []): ?>
            <div class="flash flash-error">An admin needs to add a membership plan first.</div>
        <?php endif; ?>
        <?php if ($view === 'membership' && $action === 'assign' && $planOptions === []): ?>
            <div class="flash flash-error">An admin needs to add an active monthly, quarterly, or annual plan first.</div>
        <?php endif; ?>
        <?php if ($view === 'shop' && $role === 'staff' && $productOptions === []): ?>
            <div class="flash flash-error">An admin needs to add an in-stock product first.</div>
        <?php endif; ?>
        <form class="entry-form" action="portal-save.php" method="post" <?= $view === 'shop' && $role === 'admin' ? 'enctype="multipart/form-data"' : '' ?>>
            <input type="hidden" name="csrf_token" value="<?= escape(csrf_token()) ?>">
            <input type="hidden" name="module" value="<?= escape($view) ?>">
            <?php if ($view === 'membership'): ?><input type="hidden" name="membership_action" value="<?= escape($action) ?>"><?php endif; ?>
            <div class="entry-fields">
                <?php foreach ($formFields as $field): ?>
                    <label class="entry-field" for="field-<?= escape($field['name']) ?>">
                        <span><?= escape($field['label']) ?></span>
                        <?php if ($field['type'] === 'file'): ?>
                            <input class="form-control" id="field-<?= escape($field['name']) ?>" name="<?= escape($field['name']) ?>" type="file" accept="<?= escape((string) ($field['accept'] ?? 'image/*')) ?>" <?= !empty($field['required']) ? 'required' : '' ?>>
                            <small class="entry-hint">JPG, PNG, WEBP, or GIF · up to 5 MB</small>
                        <?php elseif ($field['type'] === 'textarea'): ?>
                            <textarea class="form-control" id="field-<?= escape($field['name']) ?>" name="<?= escape($field['name']) ?>" rows="4" <?= !empty($field['required']) ? 'required' : '' ?>></textarea>
                        <?php elseif ($field['type'] === 'select' || $field['type'] === 'member-select' || $field['type'] === 'plan-select' || $field['type'] === 'product-select'): ?>
                            <select class="form-select" id="field-<?= escape($field['name']) ?>" name="<?= escape($field['name']) ?>" <?= !empty($field['required']) ? 'required' : '' ?>>
                                <option value="">Select <?= escape(strtolower($field['label'])) ?></option>
                                <?php if ($field['type'] === 'member-select'): foreach ($memberOptions as $option): ?><option value="<?= (int) $option['id'] ?>"><?= escape((string) $option['name']) ?></option><?php endforeach; ?>
                                <?php elseif ($field['type'] === 'plan-select'): foreach ($planOptions as $option): ?><option value="<?= (int) $option['id'] ?>"><?= escape((string) $option['plan_name']) ?> · <?= escape((string) $option['duration']) ?> · ₱<?= number_format((float) $option['price'], 2) ?></option><?php endforeach; ?>
                                <?php elseif ($field['type'] === 'product-select'): foreach ($productOptions as $option): ?><option value="<?= (int) $option['id'] ?>"><?= escape((string) $option['product_name']) ?> · ₱<?= number_format((float) $option['price'], 2) ?> · <?= (int) $option['stock_quantity'] ?> in stock</option><?php endforeach; ?>
                                <?php else: foreach ($field['options'] as $option): ?><option value="<?= escape($option) ?>"><?= escape($option) ?></option><?php endforeach; endif; ?>
                            </select>
                        <?php else: ?>
                            <input class="form-control" id="field-<?= escape($field['name']) ?>" name="<?= escape($field['name']) ?>" type="<?= escape($field['type']) ?>" <?= isset($field['min']) ? 'min="' . escape($field['min']) . '"' : '' ?> <?= isset($field['max']) ? 'max="' . escape($field['max']) . '"' : '' ?> <?= isset($field['step']) ? 'step="' . escape($field['step']) . '"' : '' ?> <?= isset($field['placeholder']) ? 'placeholder="' . escape($field['placeholder']) . '"' : '' ?> <?= isset($field['value']) ? 'value="' . escape($field['value']) . '"' : '' ?> <?= !empty($field['required']) ? 'required' : '' ?>>
                        <?php endif; ?>
                    </label>
                <?php endforeach; ?>
            </div>
            <div class="entry-actions"><button class="button button-primary" type="submit">Save</button><a class="button button-secondary" href="portal.php?view=<?= escape($view) ?>">Cancel</a></div>
        </form>
    </section>
<?php elseif ($view === 'reports'): ?>
    <section class="report-grid" aria-label="Reports">
        <?php foreach ([['Membership Reports', 'Active member subscriptions.', $reportCounts['members'] ?? 0, 'membership'], ['Attendance Reports', 'Check-ins recorded today.', $reportCounts['attendance'] ?? 0, 'attendance'], ['Payment Reports', 'Total paid amount.', '₱' . number_format((float) ($reportCounts['payments'] ?? 0), 2), 'payments'], ['Shop Sales Reports', 'Products sold this month.', $reportCounts['shop'] ?? 0, 'shop']] as [$title, $description, $value, $target]): ?>
            <article class="panel report-card"><h2><?= escape($title) ?></h2><p><?= escape($description) ?></p><strong class="report-value"><?= escape((string) $value) ?></strong><a class="button button-secondary" href="portal.php?view=<?= escape($target) ?>">View section</a></article>
        <?php endforeach; ?>
    </section>
<?php elseif ($view === 'profile'): ?>
    <section class="panel profile-panel"><h2>Details</h2><dl class="profile-grid"><div><dt>Full Name</dt><dd><?= escape((string) $user['name']) ?></dd></div><div><dt>Email Address</dt><dd><?= escape((string) ($user['email'] ?? '')) ?></dd></div><div><dt>Account Type</dt><dd><?= escape(ucfirst($role)) ?></dd></div><div><dt>Member ID</dt><dd><?= (int) $user['id'] ?></dd></div></dl></section>
<?php else: ?>
    <?php if ($view !== 'shop' && $view !== 'progress'): ?>
        <form class="module-search" action="portal.php" method="get"><input type="hidden" name="view" value="<?= escape($view) ?>"><label class="sr-only" for="module-search">Search <?= escape($module['title']) ?></label><input id="module-search" name="q" type="search" value="<?= escape($searchTerm) ?>" placeholder="Search..."></form>
    <?php endif; ?>
    <?php if ($view === 'progress' && $role === 'admin'): ?>
        <form class="progress-filter" action="portal.php" method="get">
            <input type="hidden" name="view" value="progress">
            <label for="progress-member">Member</label>
            <select id="progress-member" name="member_id">
                <option value="">Select a member to view weight history</option>
                <?php foreach ($memberOptions as $option): ?><option value="<?= (int) $option['id'] ?>" <?= $selectedMember === (int) $option['id'] ? 'selected' : '' ?>><?= escape((string) $option['name']) ?></option><?php endforeach; ?>
            </select>
            <button class="button button-secondary" type="submit">View Progress</button>
        </form>
    <?php endif; ?>
    <?php if ($view === 'progress' && $progressRows !== []): ?>
        <section class="panel weight-chart-panel"><div class="weight-chart-heading"><h2>Weight by day</h2><span><?= count($progressRows) ?> check-ins</span></div>
            <?php $weights = array_column($progressRows, 'weight'); $minWeight = min($weights); $maxWeight = max($weights); $spread = max(1, $maxWeight - $minWeight); $chartWidth = 620; $chartHeight = 170; $chartPoints = []; foreach ($progressRows as $i => $item) { $x = count($progressRows) === 1 ? 310 : 26 + ($i * 568 / (count($progressRows) - 1)); $y = 136 - (($item['weight'] - $minWeight) / $spread) * 96; $chartPoints[] = number_format($x, 1, '.', '') . ',' . number_format($y, 1, '.', ''); } ?>
            <svg class="weight-chart" viewBox="0 0 <?= $chartWidth ?> <?= $chartHeight ?>" role="img" aria-label="Weight in kilograms by date"><line x1="26" y1="140" x2="594" y2="140" class="chart-axis"/><polyline points="<?= escape(implode(' ', $chartPoints)) ?>" class="chart-line"/><?php foreach ($progressRows as $i => $item): $coords = explode(',', $chartPoints[$i]); ?><circle cx="<?= escape($coords[0]) ?>" cy="<?= escape($coords[1]) ?>" r="4" class="chart-point"/><text x="<?= escape($coords[0]) ?>" y="<?= min(126, (float) $coords[1] + 22) ?>" class="chart-date" text-anchor="middle"><?= escape(date('M j', strtotime($item['day']))) ?></text><?php endforeach; ?></svg>
            <div class="chart-legend">Weight (kg)</div>
        </section>
    <?php endif; ?>
    <section class="module-list">
        <h2><?= escape($module['list']) ?></h2>
        <?php if ($view === 'progress' && $role === 'admin' && $selectedMember === 0): ?>
            <div class="panel module-empty"><span class="empty-icon" aria-hidden="true">W</span><div><strong>Select a member</strong><p>Weight progress is shown for one member by day.</p></div></div>
        <?php elseif ($view === 'shop' && $rows === []): ?>
            <div class="panel module-empty"><span class="empty-icon" aria-hidden="true">P</span><div><strong>No products yet</strong><p>Add products to make them appear in the shop.</p></div></div>
        <?php elseif ($module['columns'] === []): ?>
            <div class="panel module-empty"><span class="empty-icon" aria-hidden="true">R</span><div><strong>No records yet</strong><p>This section is ready for your <?= escape(strtolower($module['title'])) ?> data.</p></div></div>
        <?php else: ?>
            <div class="table-wrap panel module-table-wrap"><table class="history-table module-table"><thead><tr><?php foreach ($module['columns'] as $column): ?><th><?= escape($column) ?></th><?php endforeach; ?></tr></thead><tbody>
            <?php if ($rows === []): ?><tr><td class="empty-cell" colspan="<?= count($module['columns']) ?>">No records found yet.</td></tr>
            <?php else: foreach ($rows as $row): ?><tr><?php foreach ($row as $index => $cell): ?><?php if ($view === 'shop' && $index === 0): ?><td><?php if ((string) $cell !== ''): ?><img class="shop-product-thumb" src="<?= escape((string) $cell) ?>" alt="<?= escape((string) $row[1]) ?>" loading="lazy"><?php else: ?><span class="shop-product-placeholder" aria-label="No product photo">No photo</span><?php endif; ?></td><?php else: ?><td><?= $index === count($row) - 1 && in_array($view, ['members', 'staff', 'membership', 'payments', 'attendance', 'workouts', 'goals', 'food', 'shop'], true) ? '<span class="status-chip">' . escape((string) $cell) . '</span>' : escape((string) $cell) ?></td><?php endif; ?><?php endforeach; ?></tr><?php endforeach; endif; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
