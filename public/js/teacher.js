function hideAllSections() {
    document.getElementById("dashboard").style.display = "none";
    document.getElementById("students-management").style.display = "none";
    document.getElementById("videos-management").style.display = "none";
    document.getElementById("quizzes-management").style.display = "none";
}

function showDashboard() {
    hideAllSections();
    document.getElementById("dashboard").style.display = "block";
    window.scrollTo(0, 0);
}

function showStudentsManagement() {
    hideAllSections();
    document.getElementById("students-management").style.display = "block";
    window.scrollTo(0, 0);
}

function showVideosManagement() {
    hideAllSections();
    document.getElementById("videos-management").style.display = "block";
    window.scrollTo(0, 0);
}

function showQuizzesManagement() {
    hideAllSections();
    document.getElementById("quizzes-management").style.display = "block";
    window.scrollTo(0, 0);
}

showDashboard();
