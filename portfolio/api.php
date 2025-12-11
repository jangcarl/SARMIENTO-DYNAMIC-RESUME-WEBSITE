<?php
// api.php
require_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

// resource: about | skills | projects | education
$resource = isset($_GET['resource']) ? $_GET['resource'] : null;
$method = $_SERVER['REQUEST_METHOD'];

// Helper: read JSON body
$body = json_decode(file_get_contents('php://input'), true);

// Simple router
switch ($resource) {
    case 'about':
        handle_about($method, $body, $conn);
        break;
    case 'skills':
        handle_skills($method, $body, $conn);
        break;
    case 'projects':
        handle_projects($method, $body, $conn);
        break;
    case 'education':
        handle_education($method, $body, $conn);
        break;
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid resource. Use resource=about|skills|projects|education']);
        break;
}

/* ---------- Handlers ---------- */

function handle_about($method, $body, $conn) {
    if ($method === 'GET') {
        $rows = [];
        $res = $conn->query("SELECT * FROM about ORDER BY id DESC");
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        echo json_encode($rows);
    } elseif ($method === 'POST') {
        // create
        if (!isset($body['title']) || !isset($body['content'])) { http_response_code(422); echo json_encode(['error'=>'Missing fields']); return; }
        $stmt = $conn->prepare("INSERT INTO about (title, content) VALUES (?, ?)");
        $stmt->bind_param('ss', $body['title'], $body['content']);
        $stmt->execute();
        echo json_encode(['id'=>$stmt->insert_id]);
    } elseif ($method === 'PUT') {
        if (!isset($body['id']) || !isset($body['title']) || !isset($body['content'])) { http_response_code(422); echo json_encode(['error'=>'Missing fields']); return; }
        $stmt = $conn->prepare("UPDATE about SET title=?, content=? WHERE id=?");
        $stmt->bind_param('ssi', $body['title'], $body['content'], $body['id']);
        $stmt->execute();
        echo json_encode(['updated'=>$stmt->affected_rows]);
    } elseif ($method === 'DELETE') {
        if (!isset($body['id'])) { http_response_code(422); echo json_encode(['error'=>'Missing id']); return; }
        $stmt = $conn->prepare("DELETE FROM about WHERE id=?");
        $stmt->bind_param('i', $body['id']);
        $stmt->execute();
        echo json_encode(['deleted'=>$stmt->affected_rows]);
    } else {
        http_response_code(405);
    }
}

function handle_skills($method, $body, $conn) {
    if ($method === 'GET') {
        $rows=[]; $res=$conn->query("SELECT * FROM skills ORDER BY id DESC"); while ($r=$res->fetch_assoc()) $rows[]=$r; echo json_encode($rows);
    } elseif ($method==='POST') {
        if(!isset($body['category']) || !isset($body['skill'])) { http_response_code(422); echo json_encode(['error'=>'Missing fields']); return; }
        $stmt=$conn->prepare("INSERT INTO skills (category, skill) VALUES (?, ?)");
        $stmt->bind_param('ss',$body['category'],$body['skill']); $stmt->execute(); echo json_encode(['id'=>$stmt->insert_id]);
    } elseif ($method==='PUT') {
        if(!isset($body['id'])||!isset($body['category'])||!isset($body['skill'])) { http_response_code(422); echo json_encode(['error'=>'Missing fields']); return; }
        $stmt=$conn->prepare("UPDATE skills SET category=?, skill=? WHERE id=?");
        $stmt->bind_param('ssi',$body['category'],$body['skill'],$body['id']); $stmt->execute(); echo json_encode(['updated'=>$stmt->affected_rows]);
    } elseif ($method==='DELETE') {
        if(!isset($body['id'])) { http_response_code(422); echo json_encode(['error'=>'Missing id']); return; }
        $stmt=$conn->prepare("DELETE FROM skills WHERE id=?"); $stmt->bind_param('i',$body['id']); $stmt->execute(); echo json_encode(['deleted'=>$stmt->affected_rows]);
    } else { http_response_code(405); }
}

function handle_projects($method, $body, $conn) {
    if ($method === 'GET') {
        $rows=[]; $res=$conn->query("SELECT * FROM projects ORDER BY id DESC"); while ($r=$res->fetch_assoc()) $rows[]=$r; echo json_encode($rows);
    } elseif ($method==='POST') {
        if(!isset($body['title'])||!isset($body['description'])) { http_response_code(422); echo json_encode(['error'=>'Missing fields']); return; }
        $tech = isset($body['tech_tags']) ? $body['tech_tags'] : null;
        $stmt=$conn->prepare("INSERT INTO projects (title, description, tech_tags) VALUES (?, ?, ?)");
        $stmt->bind_param('sss',$body['title'],$body['description'],$tech); $stmt->execute(); echo json_encode(['id'=>$stmt->insert_id]);
    } elseif ($method==='PUT') {
        if(!isset($body['id'])||!isset($body['title'])||!isset($body['description'])) { http_response_code(422); echo json_encode(['error'=>'Missing fields']); return; }
        $tech = isset($body['tech_tags']) ? $body['tech_tags'] : null;
        $stmt=$conn->prepare("UPDATE projects SET title=?, description=?, tech_tags=? WHERE id=?");
        $stmt->bind_param('sssi',$body['title'],$body['description'],$tech,$body['id']); $stmt->execute(); echo json_encode(['updated'=>$stmt->affected_rows]);
    } elseif ($method==='DELETE') {
        if(!isset($body['id'])) { http_response_code(422); echo json_encode(['error'=>'Missing id']); return; }
        $stmt=$conn->prepare("DELETE FROM projects WHERE id=?"); $stmt->bind_param('i',$body['id']); $stmt->execute(); echo json_encode(['deleted'=>$stmt->affected_rows]);
    } else { http_response_code(405); }
}

function handle_education($method, $body, $conn) {
    if ($method === 'GET') {
        $rows=[]; $res=$conn->query("SELECT * FROM education ORDER BY id DESC"); while ($r=$res->fetch_assoc()) $rows[]=$r; echo json_encode($rows);
    } elseif ($method==='POST') {
        if(!isset($body['institution'])||!isset($body['degree'])) { http_response_code(422); echo json_encode(['error'=>'Missing fields']); return; }
        $year = isset($body['year']) ? $body['year'] : null;
        $notes = isset($body['notes']) ? $body['notes'] : null;
        $stmt=$conn->prepare("INSERT INTO education (institution, degree, year, notes) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss',$body['institution'],$body['degree'],$year,$notes); $stmt->execute(); echo json_encode(['id'=>$stmt->insert_id]);
    } elseif ($method==='PUT') {
        if(!isset($body['id'])||!isset($body['institution'])||!isset($body['degree'])) { http_response_code(422); echo json_encode(['error'=>'Missing fields']); return; }
        $year = isset($body['year']) ? $body['year'] : null;
        $notes = isset($body['notes']) ? $body['notes'] : null;
        $stmt=$conn->prepare("UPDATE education SET institution=?, degree=?, year=?, notes=? WHERE id=?");
        $stmt->bind_param('ssssi',$body['institution'],$body['degree'],$year,$notes,$body['id']); $stmt->execute(); echo json_encode(['updated'=>$stmt->affected_rows]);
    } elseif ($method==='DELETE') {
        if(!isset($body['id'])) { http_response_code(422); echo json_encode(['error'=>'Missing id']); return; }
        $stmt=$conn->prepare("DELETE FROM education WHERE id=?"); $stmt->bind_param('i',$body['id']); $stmt->execute(); echo json_encode(['deleted'=>$stmt->affected_rows]);
    } else { http_response_code(405); }
}
