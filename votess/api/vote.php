<?php
require_once __DIR__ . '/../_config/db.php';
require_once __DIR__ . '/../_classes/Vote.php';
require_once __DIR__ . '/../_classes/election.php';

class VoteAPI {
    private $db;
    private $election;

    public function __construct() {
        $this->db = require __DIR__ . '/../_config/db.php';
        $GLOBALS['db'] = $this->db;
        $this->election = new Election($this->db);
    }

    public function handleRequest() {
        header('Content-Type: application/json; charset=utf-8');

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
        $path = rtrim($path, '/');
        $script = rtrim($_SERVER['SCRIPT_NAME'] ?? '', '/');

        try {
            switch ($method) {
                case 'GET':
                    if (preg_match('/\\/api\\/results\\/(\\d+)$/', $path, $matches)) {
                        $this->getResults((int)$matches[1]);
                    } else {
                        throw new Exception('Endpoint non trouve');
                    }
                    break;

                case 'POST':
                    if ($path === $script || preg_match('/\\/api\\/vote(\\.php)?$/', $path)) {
                        $this->processAPIVote();
                    } else {
                        throw new Exception('Endpoint non trouve');
                    }
                    break;

                default:
                    http_response_code(405);
                    throw new Exception('Methode non autorisee');
            }
        } catch (Exception $e) {
            if (http_response_code() === 200) {
                http_response_code(400);
            }
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    private function getResults($id_el) {
        if (!$this->election->getElectionById($id_el)) {
            throw new Exception('Election introuvable');
        }

        $results = Vote::getResultsByElection($id_el);
        $total_votes = 0;
        foreach ($results as $row) {
            $total_votes += (int)($row['votes'] ?? 0);
        }

        $data = [
            'total_votes' => $total_votes,
            'candidates' => []
        ];

        foreach ($results as $result) {
            $votes = (int)($result['votes'] ?? 0);
            $percentage = $total_votes > 0 ? round(($votes / $total_votes) * 100, 2) : 0;

            $data['candidates'][] = [
                'id' => $result['id_c'] ?? null,
                'name' => $result['nom_c'] ?? null,
                'description' => $result['description'] ?? null,
                'votes' => $votes,
                'percentage' => $percentage
            ];
        }

        echo json_encode($data);
    }

    private function processAPIVote() {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            throw new Exception('JSON invalide');
        }

        $id_c = isset($input['id_c']) ? (int)$input['id_c'] : 0;
        $id_el = isset($input['id_v']) ? (int)$input['id_v'] : 0;
        $id_e = isset($input['id_e']) ? (int)$input['id_e'] : 0;

        if ($id_c <= 0 || $id_el <= 0) {
            throw new Exception('Donnees manquantes');
        }

        if ($id_e <= 0) {
            throw new Exception('Authentification requise');
        }

        if ($this->hasUserVoted($id_e, $id_el)) {
            throw new Exception('Vote deja enregistre');
        }

        $vote = new Vote($id_e, $id_c, $id_el);
        if ($vote->save()) {
            echo json_encode(['success' => true, 'message' => 'Vote enregistre']);
        } else {
            throw new Exception('Erreur lors de l enregistrement');
        }
    }

    private function hasUserVoted($id_e, $id_el) {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM vote WHERE id_e = ? AND id_el = ?');
        $stmt->execute([$id_e, $id_el]);
        return $stmt->fetchColumn() > 0;
    }
}

$api = new VoteAPI();
$api->handleRequest();
?>
