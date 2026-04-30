<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Payroll extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('prime_model', 'pm');
        $this->load->library('session');
    }

    public function index()
    {
        $data['title'] = 'Payroll Command Center';
        $data['company'] = $this->pm->company_details();
        $data['stats'] = $this->getPayrollStats();
        $data['salary_structure'] = $this->getSalaryStructureSnapshot();
        $data['office_time'] = $this->getActiveOfficeTime();
        $data['working_day'] = $this->getWorkingDaySnapshot();
        $data['recent_payments'] = $this->getRecentPayments();
        $data['recent_leaves'] = $this->getRecentLeaves();
        $data['recent_attendance'] = $this->getRecentAttendance();
        $data['payroll_trend'] = $this->getPayrollTrend();
        $data['attendance_trend'] = $this->getAttendanceTrend();
        $data['leave_status'] = $this->getLeaveStatusBreakdown();
        $data['module_groups'] = $this->getModuleGroups();
        $data['quick_actions'] = $this->getQuickActions();

        $this->load->view('payroll/dashboard', $data);
    }

    private function hasSessionFlag($key)
    {
        return !empty($_SESSION[$key]);
    }

    private function getPayrollStats()
    {
        $year = (int) date('Y');
        $month = (int) date('m');
        $today = date('Y-m-d');

        $stats = array(
            'active_employees' => 0,
            'payout_count' => 0,
            'payout_total' => 0,
            'attendance_today' => 0,
            'attendance_rate' => 0,
            'pending_leaves' => 0,
            'festival_bonus_count' => 0,
            'performance_bonus_total' => 0,
            'salary_structure_total' => 0,
            'office_time_ready' => false,
            'working_day_ready' => false,
            'setup_score' => 0,
        );

        if ($this->db->table_exists('employees'))
        {
            $stats['active_employees'] = (int) $this->db->from('employees')
                ->where('status', 'Active')
                ->count_all_results();
        }

        if ($this->db->table_exists('emp_payment'))
        {
            $payment = $this->db->select('COUNT(empPid) AS total_items, COALESCE(SUM(tPayment), 0) AS total_amount', false)
                ->from('emp_payment')
                ->where('year', $year)
                ->where('month', $month)
                ->get()
                ->row();

            if ($payment)
            {
                $stats['payout_count'] = (int) $payment->total_items;
                $stats['payout_total'] = (float) $payment->total_amount;
            }
        }

        if ($this->db->table_exists('emp_dev_attendance'))
        {
            $attendance = $this->db->select('COUNT(DISTINCT accid) AS total_present', false)
                ->from('emp_dev_attendance')
                ->where('adate', $today)
                ->get()
                ->row();

            if ($attendance)
            {
                $stats['attendance_today'] = (int) $attendance->total_present;
            }
        }

        if ($stats['active_employees'] > 0)
        {
            $stats['attendance_rate'] = ($stats['attendance_today'] / $stats['active_employees']) * 100;
        }

        if ($this->db->table_exists('leave_apply'))
        {
            $stats['pending_leaves'] = (int) $this->db->from('leave_apply')
                ->where('status', 'Pending')
                ->count_all_results();
        }

        if ($this->db->table_exists('festival_bonus'))
        {
            $stats['festival_bonus_count'] = (int) $this->db->from('festival_bonus')->count_all_results();
        }

        if ($this->db->table_exists('prf_bonus'))
        {
            $bonus = $this->db->select('COALESCE(SUM(bonus), 0) AS total_bonus', false)
                ->from('prf_bonus')
                ->where('year', $year)
                ->where('month', $month)
                ->get()
                ->row();

            if ($bonus)
            {
                $stats['performance_bonus_total'] = (float) $bonus->total_bonus;
            }
        }

        $structure = $this->getSalaryStructureSnapshot();
        $stats['salary_structure_total'] = (float) $structure['total'];

        $officeTime = $this->getActiveOfficeTime();
        $workingDay = $this->getWorkingDaySnapshot();

        $stats['office_time_ready'] = !empty($officeTime);
        $stats['working_day_ready'] = !empty($workingDay);

        $setupChecks = 0;
        if ($stats['salary_structure_total'] >= 100) { $setupChecks++; }
        if ($stats['office_time_ready']) { $setupChecks++; }
        if ($stats['working_day_ready']) { $setupChecks++; }
        $stats['setup_score'] = round(($setupChecks / 3) * 100, 1);

        return $stats;
    }

    private function getSalaryStructureSnapshot()
    {
        if (!$this->db->table_exists('salary_structure'))
        {
            return array('row' => null, 'total' => 0);
        }

        $row = $this->db->select('*')
            ->from('salary_structure')
            ->where('ssid', 1)
            ->get()
            ->row();

        if (!$row)
        {
            return array('row' => null, 'total' => 0);
        }

        $total = (float) $row->basic + (float) $row->hrent + (float) $row->medical + (float) $row->transport;

        return array(
            'row' => $row,
            'total' => $total,
        );
    }

    private function getActiveOfficeTime()
    {
        if (!$this->db->table_exists('office_time'))
        {
            return null;
        }

        return $this->db->select('*')
            ->from('office_time')
            ->where('status', 1)
            ->order_by('ot_id', 'DESC')
            ->get()
            ->row();
    }

    private function getWorkingDaySnapshot()
    {
        if (!$this->db->table_exists('working_day'))
        {
            return null;
        }

        $current = $this->db->select('*')
            ->from('working_day')
            ->where('year', date('Y'))
            ->where('month', date('m'))
            ->order_by('wdid', 'DESC')
            ->get()
            ->row();

        if ($current)
        {
            return $current;
        }

        return $this->db->select('*')
            ->from('working_day')
            ->order_by('wdid', 'DESC')
            ->get()
            ->row();
    }

    private function getRecentPayments()
    {
        if (!$this->db->table_exists('emp_payment'))
        {
            return array();
        }

        return $this->db->select('emp_payment.empPid, emp_payment.month, emp_payment.year, emp_payment.tPayment, emp_payment.regdate, employees.empName, employees.empCode')
            ->from('emp_payment')
            ->join('employees', 'employees.empid = emp_payment.empid', 'left')
            ->order_by('emp_payment.empPid', 'DESC')
            ->limit(6)
            ->get()
            ->result();
    }

    private function getRecentLeaves()
    {
        if (!$this->db->table_exists('leave_apply'))
        {
            return array();
        }

        return $this->db->select('leave_apply.leaveCode, leave_apply.status, leave_apply.apply_day, leave_apply.regdate, employees.empName, leave_type.leaveType')
            ->from('leave_apply')
            ->join('employees', 'employees.empid = leave_apply.empid', 'left')
            ->join('leave_type', 'leave_type.ltid = leave_apply.ltid', 'left')
            ->order_by('leave_apply.laid', 'DESC')
            ->limit(6)
            ->get()
            ->result();
    }

    private function getRecentAttendance()
    {
        if (!$this->db->table_exists('emp_dev_attendance'))
        {
            return array();
        }

        return $this->db->select('emp_dev_attendance.adate, emp_dev_attendance.ain, emp_dev_attendance.aout, employees.empName, employees.empCode')
            ->from('emp_dev_attendance')
            ->join('employees', 'employees.empid = emp_dev_attendance.accid', 'left')
            ->order_by('emp_dev_attendance.autoid', 'DESC')
            ->limit(6)
            ->get()
            ->result();
    }

    private function getPayrollTrend()
    {
        $labels = array();
        $amounts = array();
        $counts = array();
        $map = array();

        if ($this->db->table_exists('emp_payment'))
        {
            $rows = $this->db->select('year, month, COALESCE(SUM(tPayment), 0) AS total_amount, COUNT(empPid) AS total_items', false)
                ->from('emp_payment')
                ->group_by(array('year', 'month'))
                ->get()
                ->result();

            foreach ($rows as $row)
            {
                $key = sprintf('%04d-%02d', $row->year, $row->month);
                $map[$key] = array(
                    'amount' => (float) $row->total_amount,
                    'count' => (int) $row->total_items,
                );
            }
        }

        $period = new DateTime(date('Y-m-01'));
        $period->modify('-5 months');

        for ($i = 0; $i < 6; $i++)
        {
            $key = $period->format('Y-m');
            $labels[] = $period->format('M Y');
            $amounts[] = isset($map[$key]) ? $map[$key]['amount'] : 0;
            $counts[] = isset($map[$key]) ? $map[$key]['count'] : 0;
            $period->modify('+1 month');
        }

        return array(
            'labels' => $labels,
            'amounts' => $amounts,
            'counts' => $counts,
        );
    }

    private function getAttendanceTrend()
    {
        $labels = array();
        $counts = array();
        $map = array();

        if ($this->db->table_exists('emp_dev_attendance'))
        {
            $rows = $this->db->select('adate, COUNT(DISTINCT accid) AS total_present', false)
                ->from('emp_dev_attendance')
                ->where('adate >=', date('Y-m-d', strtotime('-6 days')))
                ->group_by('adate')
                ->get()
                ->result();

            foreach ($rows as $row)
            {
                $map[$row->adate] = (int) $row->total_present;
            }
        }

        for ($i = 6; $i >= 0; $i--)
        {
            $date = date('Y-m-d', strtotime('-' . $i . ' days'));
            $labels[] = date('D', strtotime($date));
            $counts[] = isset($map[$date]) ? $map[$date] : 0;
        }

        return array(
            'labels' => $labels,
            'counts' => $counts,
        );
    }

    private function getLeaveStatusBreakdown()
    {
        $breakdown = array(
            'Pending' => 0,
            'Approve' => 0,
            'Cancel' => 0,
        );

        if (!$this->db->table_exists('leave_apply'))
        {
            return $breakdown;
        }

        $rows = $this->db->select('status, COUNT(laid) AS total_items', false)
            ->from('leave_apply')
            ->group_by('status')
            ->get()
            ->result();

        foreach ($rows as $row)
        {
            if (array_key_exists($row->status, $breakdown))
            {
                $breakdown[$row->status] = (int) $row->total_items;
            }
        }

        return $breakdown;
    }

    private function getQuickActions()
    {
        $actions = array(
            array(
                'enabled' => $this->hasSessionFlag('emp_payment'),
                'route' => 'nempPayment',
                'label' => 'Run Payroll',
                'detail' => 'Open salary processing',
                'icon' => 'fas fa-play',
                'tone' => 'primary',
            ),
            array(
                'enabled' => $this->hasSessionFlag('emp_attendance') && $this->hasSessionFlag('new_attendance'),
                'route' => 'newempAttend',
                'label' => 'Mark Attendance',
                'detail' => 'Capture staff in/out quickly',
                'icon' => 'fas fa-user-check',
                'tone' => 'success',
            ),
            array(
                'enabled' => $this->hasSessionFlag('leave_apply') && $this->hasSessionFlag('new_lapply'),
                'route' => 'lApply',
                'label' => 'Create Leave',
                'detail' => 'Submit a leave request',
                'icon' => 'fas fa-paper-plane',
                'tone' => 'warning',
            ),
            array(
                'enabled' => $this->hasSessionFlag('leave_list'),
                'route' => 'lApplylist',
                'label' => 'Review Requests',
                'detail' => 'Approve and track leave',
                'icon' => 'fas fa-clipboard-check',
                'tone' => 'info',
            ),
        );

        return array_values(array_filter($actions, function ($action) {
            return $action['enabled'];
        }));
    }

    private function getModuleGroups()
    {
        $groups = array(
            array(
                'title' => 'Process Payroll',
                'description' => 'Run salary operations with fewer clicks and keep the monthly cycle moving.',
                'items' => array(
                    array(
                        'enabled' => $this->hasSessionFlag('emp_payment'),
                        'route' => 'nempPayment',
                        'label' => 'New Payroll Run',
                        'detail' => 'Prepare staff salary rows for the month in one screen.',
                        'icon' => 'fas fa-money-check-dollar',
                    ),
                    array(
                        'enabled' => $this->hasSessionFlag('emp_payment'),
                        'route' => 'empPayment',
                        'label' => 'Payment Register',
                        'detail' => 'Review past salary disbursements and open payment details.',
                        'icon' => 'fas fa-wallet',
                    ),
                    array(
                        'enabled' => $this->hasSessionFlag('emp_pay_report'),
                        'route' => 'emppReport',
                        'label' => 'Payment Reports',
                        'detail' => 'See monthly and yearly payroll reports in one place.',
                        'icon' => 'fas fa-chart-column',
                    ),
                ),
            ),
            array(
                'title' => 'Time & Attendance',
                'description' => 'Capture presence, monitor shifts, and audit attendance history quickly.',
                'items' => array(
                    array(
                        'enabled' => $this->hasSessionFlag('emp_attendance'),
                        'route' => 'empAttend',
                        'label' => 'Attendance Board',
                        'detail' => 'Monitor daily attendance activity and late records.',
                        'icon' => 'fas fa-fingerprint',
                    ),
                    array(
                        'enabled' => $this->hasSessionFlag('emp_attendance') && $this->hasSessionFlag('new_attendance'),
                        'route' => 'newempAttend',
                        'label' => 'New Attendance',
                        'detail' => 'Add a new attendance entry without searching through tables.',
                        'icon' => 'fas fa-user-plus',
                    ),
                    array(
                        'enabled' => $this->hasSessionFlag('emp_attendance'),
                        'route' => 'empAttendMachine',
                        'label' => 'Machine Feed',
                        'detail' => 'Open machine-based attendance records for fast verification.',
                        'icon' => 'fas fa-microchip',
                    ),
                    array(
                        'enabled' => $this->hasSessionFlag('attendance_report'),
                        'route' => 'empAReport',
                        'label' => 'Attendance Reports',
                        'detail' => 'View daily, monthly, and yearly staff attendance reports.',
                        'icon' => 'fas fa-calendar-check',
                    ),
                ),
            ),
            array(
                'title' => 'Leave & Setup',
                'description' => 'Manage leave rules, approval flow, and payroll policy settings from one hub.',
                'items' => array(
                    array(
                        'enabled' => $this->hasSessionFlag('leave_day'),
                        'route' => 'leaveDays',
                        'label' => 'Leave Policies',
                        'detail' => 'Maintain leave types and annual entitlements.',
                        'icon' => 'fas fa-umbrella-beach',
                    ),
                    array(
                        'enabled' => $this->hasSessionFlag('leave_apply'),
                        'route' => 'lApply',
                        'label' => 'Leave Apply',
                        'detail' => 'Submit and track leave requests from the same workflow.',
                        'icon' => 'fas fa-file-signature',
                    ),
                    array(
                        'enabled' => $this->hasSessionFlag('leave_list'),
                        'route' => 'lApplylist',
                        'label' => 'Leave Approvals',
                        'detail' => 'Review pending, approved, and cancelled leave requests.',
                        'icon' => 'fas fa-clipboard-list',
                    ),
                    array(
                        'enabled' => $this->hasSessionFlag('salarystructure'),
                        'route' => 'sStructure',
                        'label' => 'Salary Structure',
                        'detail' => 'Tune component splits before running payroll again.',
                        'icon' => 'fas fa-sitemap',
                    ),
                    array(
                        'enabled' => $this->hasSessionFlag('festival_bonus'),
                        'route' => 'fBonus',
                        'label' => 'Festival Bonus',
                        'detail' => 'Set bonus rules so payroll can apply them faster.',
                        'icon' => 'fas fa-gift',
                    ),
                    array(
                        'enabled' => $this->hasSessionFlag('performance_bonus'),
                        'route' => 'pBonus',
                        'label' => 'Performance Bonus',
                        'detail' => 'Manage performance-linked payroll incentives.',
                        'icon' => 'fas fa-award',
                    ),
                    array(
                        'enabled' => $this->hasSessionFlag('working_day'),
                        'route' => 'workDays',
                        'label' => 'Working Days',
                        'detail' => 'Set month-wise working days to simplify calculations.',
                        'icon' => 'fas fa-business-time',
                    ),
                    array(
                        'enabled' => $this->hasSessionFlag('office_time'),
                        'route' => 'offTime',
                        'label' => 'Office Time',
                        'detail' => 'Configure the active office schedule and shift timing.',
                        'icon' => 'fas fa-clock',
                    ),
                ),
            ),
        );

        foreach ($groups as &$group)
        {
            $group['items'] = array_values(array_filter($group['items'], function ($item) {
                return $item['enabled'];
            }));
        }

        return array_values(array_filter($groups, function ($group) {
            return !empty($group['items']);
        }));
    }
}
