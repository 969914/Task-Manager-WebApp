<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../includes/db.php';  // Include database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
   
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h4>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h4>
            </div>
            <div class="sidebar-menu">
                <a href="#" id="createTaskBtn"><i class="fas fa-plus-circle"></i> Create Task</a>
                <a href="#" id="viewTasksBtn" class="active"><i class="fas fa-tasks"></i> View Tasks</a>
                <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar with Filters -->
            <div class="top-bar">
                <h4>Task Dashboard</h4>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <!-- Filters Section -->
                    <div class="filters">
                        <div class="row">
                            <div class="col-md-3">
                                <select id="statusFilter" class="form-control filter">
                                    <option value="">All Statuses</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Completed">Completed</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select id="priorityFilter" class="form-control filter">
                                    <option value="">All Priorities</option>
                                    <option value="High">High</option>
                                    <option value="Medium">Medium</option>
                                    <option value="Low">Low</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="date" id="deadlineFilter" class="form-control filter">
                            </div>
                            <div class="col-md-3">
                                <button id="applyFiltersBtn" class="btn btn-primary w-100">Apply Filters</button>
                            </div>
                        </div>
                    </div>

                    <!-- Task List Section -->
                    <section id="taskList">
                        <!-- Task list will be populated here -->
                    </section>
                </div>

                <div class="col-lg-4">
                    <!-- Stats Card -->
                    <div class="stats-card">
                        <h5>Task Statistics</h5>
                        <div class="chart-container">
                            <canvas id="taskStatsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal for creating new tasks -->
        <div id="createTaskModal" class="modal">
            <div class="modal-content">
                <h3>Create New Task</h3>
                <form id="createTaskForm">
                    <div class="form-group">
                        <label for="taskTitle">Task Name</label>
                        <input type="text" id="taskTitle" placeholder="Enter task name" required>
                    </div>
                    <div class="form-group">
                        <label for="taskDescription">Description</label>
                        <textarea id="taskDescription" placeholder="Enter task description"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="taskDeadline">Deadline</label>
                        <input type="date" id="taskDeadline" required>
                    </div>
                    <div class="form-group">
                        <label for="taskPriority">Priority</label>
                        <select id="taskPriority">
                            <option value="High">High</option>
                            <option value="Medium">Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="button" id="closeModalBtn" class="cancel-btn">Cancel</button>
                        <button type="submit" class="submit-btn">Create Task</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal for editing tasks -->
        <div id="editTaskModal" class="modal">
            <div class="modal-content">
                <h3>Edit Task</h3>
                <form id="editTaskForm">
                    <div class="form-group">
                        <label for="editTaskTitle">Task Name</label>
                        <input type="text" id="editTaskTitle" placeholder="Enter task name" required>
                    </div>
                    <div class="form-group">
                        <label for="editTaskDescription">Description</label>
                        <textarea id="editTaskDescription" placeholder="Enter task description"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="editTaskDeadline">Deadline</label>
                        <input type="date" id="editTaskDeadline" required>
                    </div>
                    <div class="form-group">
                        <label for="editTaskPriority">Priority</label>
                        <select id="editTaskPriority">
                            <option value="High">High</option>
                            <option value="Medium">Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="button" id="closeEditModalBtn" class="cancel-btn">Cancel</button>
                        <button type="submit" class="submit-btn">Update Task</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize chart
            const ctx = document.getElementById('taskStatsChart').getContext('2d');
            const taskStatsChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Completed', 'Pending'],
                    datasets: [{
                        data: [0, 0],
                        backgroundColor: ['#1cc88a', '#f6c23e'],
                        hoverBackgroundColor: ['#17a673', '#dda20a'],
                        hoverBorderColor: "rgba(234, 236, 244, 1)",
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        }
                    }
                }
            });

            // Load tasks with filters and update chart
            function loadTasks() {
                $.ajax({
                    url: 'get_tasks.php',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        status: $('#statusFilter').val(),
                        priority: $('#priorityFilter').val(),
                        deadline: $('#deadlineFilter').val()
                    },
                    success: function(tasks) {
                        // Check if response is valid
                        if (!tasks) {
                            console.error('Empty response received');
                            return;
                        }
                        
                        // If response is an error object
                        if (tasks.status && tasks.status === 'error') {
                            console.error(tasks.message);
                            return;
                        }
                        
                        let taskListHtml = '';
                        let completedCount = 0;
                        let pendingCount = 0;

                        tasks.forEach(function(task) {
                            // Count tasks by status for the chart
                            if (task.status === 'Completed') {
                                completedCount++;
                            } else {
                                pendingCount++;
                            }

                            // Determine priority and status classes
                            const priorityClass = `priority-${task.priority.toLowerCase()}`;
                            const statusClass = `status-${task.status.toLowerCase()}`;

                            taskListHtml += `
                                <div class="task-card">
                                    <div class="task-header">
                                        <h5 class="task-title">${task.title}</h5>
                                        <div class="task-actions">
                                            <button class="btn-action btn-edit editTaskBtn" data-id="${task.id}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn-action btn-delete deleteTaskBtn" data-id="${task.id}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            ${task.status === 'Pending' ? 
                                                `<button class="btn-action btn-complete updateStatusBtn" data-id="${task.id}" data-status="Completed">
                                                    <i class="fas fa-check"></i>
                                                </button>` : ''
                                            }
                                        </div>
                                    </div>
                                    ${task.description ? `<div class="task-description">${task.description}</div>` : ''}
                                    <div class="task-meta">
                                        <span><strong>Priority:</strong> <span class="${priorityClass}">${task.priority}</span></span> | 
                                        <span><strong>Deadline:</strong> ${task.deadline}</span> | 
                                        <span><strong>Status:</strong> <span class="${statusClass}">${task.status}</span></span>
                                    </div>
                                </div>
                            `;
                        });

                        $('#taskList').html(taskListHtml);
                        
                        // Update the chart data
                        taskStatsChart.data.datasets[0].data = [completedCount, pendingCount];
                        taskStatsChart.update();
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                        console.log('Response:', xhr.responseText);
                        alert('Error loading tasks. Please try again.');
                    }
                });
            }

            // Apply filters when button is clicked
            $('#applyFiltersBtn').click(function() {
                loadTasks();
            });

            // Open task creation modal
            $('#createTaskBtn').click(function() {
                $('#createTaskModal').show();
            });

            // Close task creation modal
            $('#closeModalBtn').click(function() {
                $('#createTaskModal').hide();
            });

            // Create new task
            $('#createTaskForm').submit(function(e) {
                e.preventDefault();

                const title = $('#taskTitle').val();
                const description = $('#taskDescription').val();
                const deadline = $('#taskDeadline').val();
                const priority = $('#taskPriority').val();

                $.ajax({
                    url: 'create_task.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        title: title,
                        description: description,
                        deadline: deadline,
                        priority: priority
                    },
                    success: function(data) {
                        if (data.status === 'success') {
                            alert(data.message);
                            loadTasks();
                            $('#createTaskModal').hide();
                            $('#createTaskForm')[0].reset();
                        } else {
                            alert(data.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        alert("There was an error creating the task.");
                    }
                });
            });

            // Edit task
            $(document).on('click', '.editTaskBtn', function() {
                const taskId = $(this).data('id');
                $.ajax({
                    url: 'get_task.php',
                    type: 'GET',
                    dataType: 'json',
                    data: { task_id: taskId },
                    success: function(task) {
                        if (task) {
                            $('#editTaskTitle').val(task.title);
                            $('#editTaskDescription').val(task.description);
                            $('#editTaskDeadline').val(task.deadline);
                            $('#editTaskPriority').val(task.priority);
                            $('#editTaskForm').attr('data-id', task.id);
                            $('#editTaskModal').show();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        alert('Error loading task details.');
                    }
                });
            });

            // Close edit modal
            $('#closeEditModalBtn').click(function() {
                $('#editTaskModal').hide();
            });

            // Update task
            $('#editTaskForm').submit(function(e) {
                e.preventDefault();
                const taskId = $('#editTaskForm').attr('data-id');
                const title = $('#editTaskTitle').val();
                const description = $('#editTaskDescription').val();
                const deadline = $('#editTaskDeadline').val();
                const priority = $('#editTaskPriority').val();

                $.ajax({
                    url: 'update_task.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        task_id: taskId,
                        title: title,
                        description: description,
                        deadline: deadline,
                        priority: priority
                    },
                    success: function(data) {
                        if (data.status === 'success') {
                            alert(data.message);
                            loadTasks();
                            $('#editTaskModal').hide();
                        } else {
                            alert(data.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        alert('Error updating task.');
                    }
                });
            });

            // Delete task
            $(document).on('click', '.deleteTaskBtn', function() {
                const taskId = $(this).data('id');
                if (confirm("Are you sure you want to delete this task?")) {
                    $.ajax({
                        url: 'delete_task.php',
                        type: 'POST',
                        dataType: 'json',
                        data: { task_id: taskId },
                        success: function(data) {
                            if (data.status === 'success') {
                                alert(data.message);
                                loadTasks();
                            } else {
                                alert(data.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                            alert('Error deleting task.');
                        }
                    });
                }
            });

            // Update task status
            $(document).on('click', '.updateStatusBtn', function() {
                const taskId = $(this).data('id');
                const newStatus = $(this).data('status');

                $.ajax({
                    url: 'update_status.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        task_id: taskId,
                        status: newStatus
                    },
                    success: function(data) {
                        if (data.status === 'success') {
                            alert(data.message);
                            loadTasks();
                        } else {
                            alert(data.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        alert('Error updating task status.');
                    }
                });
            });

            // Initially load tasks
            loadTasks();
        });
    </script>
</body>
</html>