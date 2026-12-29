// =====================================
// 1. RECUPERATION DES ELEMENTS HTML
// =====================================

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
const taskList = document.getElementById('taskList');

let tasks = [];

// =====================================
// 2. COMMUNICATION AVEC L'API PHP
// =====================================

async function apiRequest(url, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {}
    };

    if (data !== null) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(data);
    }

    const response = await fetch(url, options);

    let result;

    try {
        result = await response.json();
    } catch {
        throw new Error('Réponse invalide du serveur.');
    }

    if (!response.ok) {
        throw new Error(result.message || 'Une erreur est survenue.');
    }

    return result;
}

// =====================================
// 3. CHARGEMENT DES TACHES
// =====================================

async function loadTasks() {
    try {
        tasks = await apiRequest('api/getTasks.php');
        displayTasks();
    } catch (error) {
        alert('Impossible de charger les tâches : ' + error.message);
    }
}

// =====================================
// 4. AFFICHAGE DES TACHES
// =====================================

function displayTasks() {
    taskList.innerHTML = '';

    const searchText = searchInput.value.trim().toLowerCase();
    const filterValue = taskFilter.value;

    const filteredTasks = tasks.filter(function(task) {
        const title = String(task.titre || '').toLowerCase();
        const category = String(task.categorie || '').toLowerCase();
        const priority = String(task.priorite || '').toLowerCase();

        const matchesSearch =
            title.includes(searchText) ||
            category.includes(searchText) ||
            priority.includes(searchText);

        const isCompleted = Number(task.statut) === 1;

        const matchesFilter =
            filterValue === 'all' ||
            (filterValue === 'completed' && isCompleted) ||
            (filterValue === 'pending' && !isCompleted);

        return matchesSearch && matchesFilter;
    });

    if (filteredTasks.length === 0) {
        const emptyMessage = document.createElement('li');
        emptyMessage.className = 'empty-message';

        emptyMessage.textContent = tasks.length === 0
            ? 'Aucune tâche pour le moment. Ajoutez votre première tâche !'
            : 'Aucune tâche ne correspond à votre recherche.';

        taskList.appendChild(emptyMessage);
        updateStats();
        return;
    }

    filteredTasks.forEach(function(task) {
        const taskItem = document.createElement('li');

        const isCompleted = Number(task.statut) === 1;

        if (isCompleted) {
            taskItem.classList.add('completed');
        }

        // Informations de la tâche
        const taskInfo = document.createElement('div');
        taskInfo.className = 'task-info';

        const title = document.createElement('span');
        title.className = 'task-title';
        title.textContent = task.titre;

        const metadata = document.createElement('div');
        metadata.className = 'task-metadata';

        const category = document.createElement('span');
        category.className = 'task-category';
        category.textContent = 'Catégorie : ' + task.categorie;

        const priority = document.createElement('span');
        priority.className = 'task-priority priority-' + task.priorite;
        priority.textContent = 'Priorité : ' + task.priorite;

        const date = document.createElement('span');
        date.className = 'task-date';

        if (task.date_limite) {
            const dateParts = task.date_limite.split('-');

            date.textContent = dateParts.length === 3
                ? 'Échéance : ' + dateParts[2] + '/' + dateParts[1] + '/' + dateParts[0]
                : 'Échéance : ' + task.date_limite;
        } else {
            date.textContent = 'Aucune date';
        }

        metadata.append(category, priority, date);
        taskInfo.append(title, metadata);

        // Boutons d'action
        const actions = document.createElement('div');
        actions.className = 'task-actions';

        // =====================================
        // BOUTON TERMINER
        // =====================================

        const completeBtn = document.createElement('button');
        completeBtn.className = 'complete-btn';
        completeBtn.textContent = isCompleted ? 'À refaire' : 'Terminer';

        completeBtn.addEventListener('click', async function() {
            try {
                await apiRequest('api/updateTask.php', 'POST', {
                    id: Number(task.id),
                    titre: task.titre,
                    categorie: task.categorie,
                    priorite: task.priorite,
                    date_limite: task.date_limite,
                    statut: isCompleted ? 0 : 1
                });

                await loadTasks();
            } catch (error) {
                alert(error.message);
            }
        });

        // =====================================
        // BOUTON MODIFIER
        // =====================================

        const editBtn = document.createElement('button');
        editBtn.className = 'edit-btn';
        editBtn.textContent = 'Modifier';

        editBtn.addEventListener('click', async function() {
            const newText = prompt('Modifier le titre :', task.titre);

            if (newText === null || newText.trim() === '') {
                return;
            }

            const newCategory = prompt(
                'Catégorie (Travail, Personnel ou Études) :',
                task.categorie
            );

            if (newCategory === null || newCategory.trim() === '') {
                return;
            }

            const newPriority = prompt(
                'Priorité (basse, moyenne ou haute) :',
                task.priorite
            );

            if (newPriority === null || newPriority.trim() === '') {
                return;
            }

            const newDate = prompt(
                'Date limite (AAAA-MM-JJ) :',
                task.date_limite
            );

            if (newDate === null || newDate.trim() === '') {
                return;
            }

            try {
                await apiRequest('api/updateTask.php', 'POST', {
                    id: Number(task.id),
                    titre: newText.trim(),
                    categorie: newCategory.trim(),
                    priorite: newPriority.trim(),
                    date_limite: newDate.trim(),
                    statut: Number(task.statut)
                });

                await loadTasks();

                alert('Tâche modifiée avec succès !');

            } catch (error) {
                alert(error.message);
            }
        });

        // =====================================
        // BOUTON SUPPRIMER
        // =====================================

        const deleteBtn = document.createElement('button');
        deleteBtn.className = 'delete-btn';
        deleteBtn.textContent = 'Supprimer';

        deleteBtn.addEventListener('click', async function() {
            if (!confirm('Voulez-vous vraiment supprimer cette tâche ?')) {
                return;
            }

            try {
                await apiRequest('api/deleteTask.php', 'POST', {
                    id: Number(task.id)
                });

                await loadTasks();

            } catch (error) {
                alert(error.message);
            }
        });

        actions.append(completeBtn, editBtn, deleteBtn);
        taskItem.append(taskInfo, actions);
        taskList.appendChild(taskItem);
    });

    updateStats();
}

// =====================================
// 5. MISE A JOUR DES STATISTIQUES
// =====================================

function updateStats() {
    const total = tasks.length;

    const completed = tasks.filter(function(task) {
        return Number(task.statut) === 1;
    }).length;

    const remaining = total - completed;

    totalTasks.textContent = total;
    completedTasks.textContent = completed;
    remainingTasks.textContent = remaining;
}

// =====================================
// 6. AJOUTER UNE TACHE
// =====================================

addTaskBtn.addEventListener('click', async function() {
    const titre = taskInput.value.trim();
    const categorie = taskCategory.value;
    const priorite = taskPriority.value;
    const date_limite = taskDate.value;

    if (titre === '') {
        alert('Veuillez saisir une tâche !');
        return;
    }

    if (categorie === '') {
        alert('Veuillez choisir une catégorie !');
        return;
    }

    if (date_limite === '') {
        alert('Veuillez choisir une date !');
        return;
    }

    try {
        await apiRequest('api/addTask.php', 'POST', {
            titre: titre,
            categorie: categorie,
            priorite: priorite,
            date_limite: date_limite
        });

        taskInput.value = '';
        taskDate.value = '';

        await loadTasks();

    } catch (error) {
        alert('Erreur lors de l’ajout : ' + error.message);
    }
});

// =====================================
// 7. RECHERCHE ET FILTRES
// =====================================

searchInput.addEventListener('input', displayTasks);
taskFilter.addEventListener('change', displayTasks);

// =====================================
// 8. CHARGEMENT INITIAL
// =====================================

loadTasks();