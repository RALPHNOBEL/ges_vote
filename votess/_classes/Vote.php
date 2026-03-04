<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

class Vote
{
    private $id_e;
    private $id_c;
    private $id_el;
    private $date_vote;

    public function __construct($id_e = null, $id_c = null, $id_el = null)
    {
        $this->id_e = $id_e;
        $this->id_c = $id_c;
        $this->id_el = $id_el;
        $this->date_vote = date('Y-m-d H:i:s');
    }

    /* =======================
       ENREGISTRER UN VOTE
    ======================= */
    public function save()
    {
        global $db;

        // Vérifier si l'étudiant a déjà voté
        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM vote WHERE id_e = ? AND id_el = ?"
        );
        $stmt->execute([$this->id_e, $this->id_el]);

        if ($stmt->fetchColumn() > 0) {
            return false;
        }

        // Insérer le vote
        $stmt = $db->prepare(
            "INSERT INTO vote (id_e, id_c, id_el, date_vote)
             VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([
            $this->id_e,
            $this->id_c,
            $this->id_el,
            $this->date_vote
        ]);
    }

    /* =======================
       RÉSULTATS PAR ÉLECTION
    ======================= */
    public static function getResultsByElection($id_el)
    {
        global $db;

        $sql = "
            SELECT 
                c.id_c,
                c.nom_c,
                c.description,
                COUNT(v.id_v) AS votes
            FROM candidate c
            LEFT JOIN vote v 
                ON c.id_c = v.id_c 
                AND v.id_el = :id_el
            GROUP BY c.id_c, c.nom_c, c.description
            ORDER BY votes DESC
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute(['id_el' => $id_el]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
