// assets/js/main.js - Simple Working Version
console.log('TaskFlow loaded');

// When page loads
document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing TaskFlow...');
    
    setupModal();
    setupFilters();
    setupDragDrop();
});

// 1. MODAL FUNCTIONS
function setupModal() {
    console.log('Setting up modal...');
    
    const addBtn = document.getElementById('addTaskBtn');
    const modal = document.getElementById('addTaskModal');
    const closeBtns = document.querySelectorAll('.close-modal');
    const addForm = document.getElementById('addTaskForm');
    
    // Open modal
    if (addBtn && modal) {
        addBtn.addEventListener('click', function() {
            console.log('Opening modal');
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    }
    
    // Close buttons
    closeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const modal = this.closest('.modal');
            modal.classList.remove('active');
            document.body.style.overflow = '';
        });
    });
    
    // Close when clicking outside
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            e.target.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
    
    // Add Task Form
    if (addForm) {
        addForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            console.log('Submitting task form...');
            
            // Get form data
            const formData = new FormData(this);
            formData.append('action', 'add_task');
            
            // Simple validation
            const title = document.getElementById('taskTitle').value;
            if (!title.trim()) {
                alert('Please enter a task title');
                return;
            }
            
            // Show loading
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            submitBtn.disabled = true;
            
            try {
                // Send to server
                const response = await fetch('index.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                console.log('Server response:', result);
                
                if (result.success) {
                    // Close modal
                    const modal = document.getElementById('addTaskModal');
                    modal.classList.remove('active');
                    document.body.style.overflow = '';
                    
                    // Reset form
                    addForm.reset();
                    
                    // Show success
                    alert('Task added successfully! Page will reload.');
                    
                    // Reload to show new task
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    alert('Error: ' + (result.error || 'Failed to add task'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Network error. Please try again.');
            } finally {
                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    }
}

// 2. FILTER FUNCTIONS
function setupFilters() {
    console.log('Setting up filters...');
    
    const filterBtns = document.querySelectorAll('.filter-btn');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.dataset.filter;
            console.log('Filtering by:', filter);
            
            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Filter tasks
            const tasks = document.querySelectorAll('.task-card');
            tasks.forEach(task => {
                if (filter === 'all' || task.dataset.priority === filter) {
                    task.style.display = 'block';
                } else {
                    task.style.display = 'none';
                }
            });
        });
    });
}

// 3. DRAG & DROP FUNCTIONS
function setupDragDrop() {
    console.log('Setting up drag & drop...');
    
    let draggedTask = null;
    
    // Make tasks draggable
    const tasks = document.querySelectorAll('.task-card');
    tasks.forEach(task => {
        task.addEventListener('dragstart', function(e) {
            draggedTask = this;
            this.classList.add('dragging');
            console.log('Dragging task:', this.dataset.taskId);
        });
        
        task.addEventListener('dragend', function() {
            this.classList.remove('dragging');
            draggedTask = null;
        });
    });
    
    // Setup drop zones
    const columns = document.querySelectorAll('.kanban-column');
    columns.forEach(col => {
        col.addEventListener('dragover', function(e) {
            e.preventDefault();
        });
        
        col.addEventListener('drop', async function(e) {
            e.preventDefault();
            
            if (!draggedTask) return;
            
            const taskId = draggedTask.dataset.taskId;
            const newStatus = this.dataset.status;
            
            console.log(`Moving task ${taskId} to ${newStatus}`);
            
            // Send update to server
            try {
                const formData = new FormData();
                formData.append('action', 'update_task');
                formData.append('task_id', taskId);
                formData.append('status', newStatus);
                
                const response = await fetch('index.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Move the task in UI
                    const taskList = this.querySelector('.task-list');
                    taskList.appendChild(draggedTask);
                    
                    // Show success
                    alert('Task moved successfully!');
                    
                    // Reload to update progress
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                } else {
                    alert('Failed to move task');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error moving task');
            }
        });
    });
}

// Simple notification function
function showAlert(message, type = 'info') {
    const div = document.createElement('div');
    div.textContent = message;
    div.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'error' ? '#EF4444' : '#10B981'};
        color: white;
        border-radius: 8px;
        z-index: 9999;
        font-family: Arial, sans-serif;
    `;
    
    document.body.appendChild(div);
    
    setTimeout(() => {
        div.remove();
    }, 3000);
}