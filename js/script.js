const taskInput = document.getElementById('taskInput');
const addTaskBtn = document.getElementById('addTaskBtn');
const totalTasks = document.getElementById('totalTasks');
const completedTasks = document.getElementById('completedTasks');
const remainingTasks = document.getElementById('remainingTasks');
const searchInput = document.getElementById('searchInput');
const taskCategory = document.getElementById('taskCategory');
const taskPriority = document.getElementById('taskPriority');
const taskDate = document.getElementById('taskDate');
const taskFilter = document.getElementById('taskFilter');

function saveTasks() {
    const tasks = document.getElementById('taskList').innerHTML;
    localStorage.setItem('tasks', tasks);
}

function loadTasks() {
    const savedTasks = localStorage.getItem('tasks');

    if (savedTasks) {
        const taskList = document.getElementById('taskList');
        taskList.innerHTML = savedTasks;

        const tasks = taskList.querySelectorAll('li');
        tasks.forEach(function(taskItem) {
            const buttons = taskItem.querySelectorAll('button');
            const deleteBtn = buttons[0];
            const editBtn = buttons[1];

            deleteBtn.addEventListener('click', function(event) {
                event.stopPropagation();
                taskItem.remove();
                updateStats();
                saveTasks();
            });

            editBtn.addEventListener('click', function(event) {
                event.stopPropagation();

                const newText = prompt('Modifier votre tâche :', taskItem.firstChild.textContent);

                if (newText !== null && newText.trim() !== '') {
                    taskItem.firstChild.textContent = newText.trim();
                    saveTasks();
                }
            });
            taskItem.addEventListener('click', function() {
                taskItem.classList.toggle('completed');
                updateStats();
                saveTasks();
            });
        });
    }

    updateStats();
    applyTaskFilter();
}

function updateStats() {
    const task = document.querySelectorAll('#taskList li');

    const total = task.length;
    const completed = document.querySelectorAll('#taskList li.completed').length;
    const remaining = total - completed;

    totalTasks.textContent = total;
    completedTasks.textContent = completed;
    remainingTasks.textContent = remaining;
} 

function applyTaskFilter() {
    const filterValue = taskFilter.value;
    const tasks = document.querySelectorAll('#taskList li');

    tasks.forEach(function(task) {
        if (filterValue === 'all') {
            task.style.display = '';
        } else if (filterValue === 'pending') {
            task.style.display = task.classList.contains('completed') ? 'none' : '';
        } else if (filterValue === 'completed') {
            task.style.display = task.classList.contains('completed') ? '' : 'none';
        }
    });
}
taskFilter.addEventListener('change', applyTaskFilter);

addTaskBtn.addEventListener('click', function() {
    let taskText = taskInput.value.trim();
    const categoryText = taskCategory.value;
    const priorityText = taskPriority.value;
    const dateText = taskDate.value;
    if (taskText === '') {
        alert('Veuillez saisir une tâche !');
        return;
    }
    const taskItem = document.createElement('li');
    taskItem.textContent = taskText;
    taskItem.dataset.category = categoryText;
    taskItem.dataset.priority = priorityText;
    taskItem.dataset.date = dateText;
    const categoryLabel = document.createElement('span');
    categoryLabel.textContent = ' - ' + categoryText;
    taskItem.appendChild(categoryLabel);
    const priorityLabel = document.createElement('span');
    priorityLabel.textContent = ' - ' + priorityText;
    taskItem.appendChild(priorityLabel);
    const dateLabel = document.createElement('span');
    dateLabel.textContent = ' - ' + dateText;
    taskItem.appendChild(dateLabel);
    const deleteBtn = document.createElement('button');
    const editBtn = document.createElement('button');
    editBtn.textContent = 'Modifier';
    editBtn.addEventListener('click', function(event) {
        event.stopPropagation();
    
    const newText = prompt('Modifier votre tâche :', taskText);

        if (newText !== null && newText.trim() !== '') {
            taskText = newText.trim();
            taskItem.firstChild.textContent = taskText;
            saveTasks();
        }
    });
    deleteBtn.textContent = 'Supprimer';
    deleteBtn.addEventListener('click' , function(event) {
        event.stopPropagation();
        taskItem.remove();
        updateStats();
        saveTasks();
    });
    taskItem.appendChild(deleteBtn);
    taskItem.appendChild(editBtn);
    taskItem.addEventListener('click', function() {
        taskItem.classList.toggle('completed');
        updateStats();
        saveTasks();
    });

    document.getElementById('taskList').appendChild(taskItem);
    updateStats();
    saveTasks();

    taskInput.value = '';
});
searchInput.addEventListener('input', function() {
    const searchText = searchInput.value.toLowerCase();
    const tasks = document.querySelectorAll('#taskList li');
    tasks.forEach(function(task) {
        const taskText = task.firstChild.textContent.toLowerCase();
        if (taskText.includes(searchText)) {
            task.style.display = '';
        } else {
            task.style.display = 'none';
        }
    });
}); 
loadTasks();