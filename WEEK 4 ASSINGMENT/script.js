
let tasks = JSON.parse(localStorage.getItem("tasks")) || [];

let taskInput = document.querySelector("#taskInput");

let addBtn = document.querySelector("#addBtn");

let taskList = document.querySelector("#taskList");


// Save tasks in localStorage
function saveTasks() {
    localStorage.setItem("tasks", JSON.stringify(tasks));
}


// Display tasks on webpage
function render() {

    taskList.innerHTML = "";

    tasks.forEach(function(task, index) {

        let li = document.createElement("li");

        let checkbox = document.createElement("input");
        checkbox.type = "checkbox";
        checkbox.checked = task.done;

        let span = document.createElement("span");
        span.textContent = task.text;

        if (task.done) {
            span.classList.add("completed");
        }

        let deleteBtn = document.createElement("button");
        deleteBtn.textContent = "Delete";
        deleteBtn.classList.add("deleteBtn");

        checkbox.addEventListener("change", function() {
            toggleTask(index);
        });

        deleteBtn.addEventListener("click", function() {
            deleteTask(index);
        });

        li.appendChild(checkbox);
        li.appendChild(span);
        li.appendChild(deleteBtn);

        taskList.appendChild(li);

    });

}


// Add new task
function addTask() {

    let taskText = taskInput.value.trim();

    if (taskText === "") {
        return;
    }

    let newTask = {
        text: taskText,
        done: false
    };

    tasks.push(newTask);

    saveTasks();

    render();

    taskInput.value = "";

}


// Mark task complete or incomplete
function toggleTask(index) {

    tasks[index].done = !tasks[index].done;

    saveTasks();

    render();

}


// Delete task
function deleteTask(index) {

    tasks.splice(index, 1);

    saveTasks();

    render();

}


// Add button event
addBtn.addEventListener("click", addTask);


// Add task using Enter key
taskInput.addEventListener("keydown", function(event) {

    if (event.key === "Enter") {
        addTask();
    }

});


// Display saved tasks when page loads
render();
