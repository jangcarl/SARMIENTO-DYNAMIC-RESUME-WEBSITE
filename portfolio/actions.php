<?php
require "db.php";

/* ---------------- ABOUT ---------------- */
if ($_POST['action'] == "add_about") {
    $stmt = $conn->prepare("INSERT INTO about (title, content) VALUES (?, ?)");
    $stmt->bind_param("ss", $_POST['title'], $_POST['content']);
    $stmt->execute();
}

if ($_POST['action'] == "update_about") {
    $stmt = $conn->prepare("UPDATE about SET title=?, content=? WHERE id=?");
    $stmt->bind_param("ssi", $_POST['title'], $_POST['content'], $_POST['id']);
    $stmt->execute();
}

if ($_POST['action'] == "delete_about") {
    $conn->query("DELETE FROM about WHERE id=" . intval($_POST['id']));
}


/* ---------------- SKILLS ---------------- */
if ($_POST['action'] == "add_skill") {
    $stmt = $conn->prepare("INSERT INTO skills (category, skill) VALUES (?, ?)");
    $stmt->bind_param("ss", $_POST['category'], $_POST['skill']);
    $stmt->execute();
}

if ($_POST['action'] == "update_skill") {
    $stmt = $conn->prepare("UPDATE skills SET category=?, skill=? WHERE id=?");
    $stmt->bind_param("ssi", $_POST['category'], $_POST['skill'], $_POST['id']);
    $stmt->execute();
}

if ($_POST['action'] == "delete_skill") {
    $conn->query("DELETE FROM skills WHERE id=" . intval($_POST['id']));
}


/* ---------------- PROJECTS ---------------- */
if ($_POST['action'] == "add_project") {
    $stmt = $conn->prepare("INSERT INTO projects (title, description, tech_tags) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST['title'], $_POST['description'], $_POST['tech_tags']);
    $stmt->execute();
}

if ($_POST['action'] == "update_project") {
    $stmt = $conn->prepare("UPDATE projects SET title=?, description=?, tech_tags=? WHERE id=?");
    $stmt->bind_param("sssi", $_POST['title'], $_POST['description'], $_POST['tech_tags'], $_POST['id']);
    $stmt->execute();
}

if ($_POST['action'] == "delete_project") {
    $conn->query("DELETE FROM projects WHERE id=" . intval($_POST['id']));
}


/* ---------------- EDUCATION ---------------- */
if ($_POST['action'] == "add_edu") {
    $stmt = $conn->prepare("INSERT INTO education (institution, degree, year, notes) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $_POST['institution'], $_POST['degree'], $_POST['year'], $_POST['notes']);
    $stmt->execute();
}

if ($_POST['action'] == "update_edu") {
    $stmt = $conn->prepare("UPDATE education SET institution=?, degree=?, year=?, notes=? WHERE id=?");
    $stmt->bind_param("ssssi", $_POST['institution'], $_POST['degree'], $_POST['year'], $_POST['notes'], $_POST['id']);
    $stmt->execute();
}

if ($_POST['action'] == "delete_edu") {
    $conn->query("DELETE FROM education WHERE id=" . intval($_POST['id']));
}

header("Location: index.php");
exit();
?>
