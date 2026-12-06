<?php

function Connexion() : PDO {
    try {
        $connexion = new PDO('mysql:host=localhost;dbname=be_healthy;charset=utf8', 'root', '');
        $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $connexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $connexion;
    } catch (PDOException $e) {
        die('Erreur PDO : ' . $e->getMessage());
    } catch (Exception $e) {
        die('Erreur Générale : ' . $e->getMessage());
    }
}

function authentifierUser(string $email, string $mdp): ?string {
    $connexion = Connexion();

    $stmt = $connexion->prepare("SELECT * FROM utilisateur WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();
    $stmt->closeCursor();

    if (!$user) {
        return "Aucun compte associé à cette adresse e-mail.";
    }

    if (empty($user['mdp'])) {
        return "Ce compte est associé à un compte Google, veuillez utiliser le bouton associé.";
    }

    if (!password_verify($mdp, $user['mdp'])) {
        return "Mot de passe incorrect.";
    }

    $_SESSION['user'] = [
        'id'            => (int)$user['id_user'],
        'nom'           => $user['nom'],
        'prenom'        => $user['prenom'],
        'email'         => $user['email'],
        'dateNaissance' => $user['dateNaissance'],
        'sexe'          => $user['sexe'],
        'taille'        => $user['taille'],
        'poids'         => $user['poids'],
        'pointXP'       => (int)$user['pointXP']
    ];

    header('Location: filesPHP/index.php');
    exit();
}

function creerUser(string $nom, string $prenom, string $email, string $mdp, ?DateTime $dateNaissance, string $sexe): ?string {
    $connexion = Connexion();

    $stmt = $connexion->prepare("SELECT id_user FROM utilisateur WHERE email = :email");
    $stmt->execute(['email' => $email]);
    if ($stmt->fetch()) {
        return "Cette adresse email est déjà utilisée.";
    }

    $hashMdp = password_hash($mdp, PASSWORD_DEFAULT);
    $dateSql = $dateNaissance ? $dateNaissance->format('Y-m-d') : null;

    $requete = $connexion->prepare(
        "INSERT INTO utilisateur (nom, prenom, email, mdp, dateNaissance, sexe) 
         VALUES (:nom, :prenom, :email, :mdp, :dateNaissance, :sexe)"
    );

    $reussite = $requete->execute([
        'nom'           => $nom,
        'prenom'        => $prenom,
        'email'         => $email,
        'mdp'           => $hashMdp,
        'dateNaissance' => $dateSql,
        'sexe'          => $sexe
    ]);

    if (!$reussite) {
        return "Problème lors de la création du compte.";
    }

    $_SESSION['user'] = [
        'id'            => (int)$connexion->lastInsertId(),
        'nom'           => $nom,
        'prenom'        => $prenom,
        'email'         => $email,
        'dateNaissance' => $dateNaissance ? $dateNaissance->format('d/m/Y') : null,
        'sexe'          => $sexe
    ];

    return null;
}

function connecterOuCreerUserGoogle(string $googleId, string $email, string $prenom, string $nom): void
{
    $connexion = Connexion();

    $stmt = $connexion->prepare("SELECT * FROM utilisateur WHERE google_id = :gid OR email = :email");
    $stmt->execute(['gid' => $googleId, 'email' => $email]);
    $user = $stmt->fetch();

    if ($user) {
        if (empty($user['google_id'])) {
            $update = $connexion->prepare("UPDATE utilisateur SET google_id = :gid WHERE id_user = :id");
            $update->execute(['gid' => $googleId, 'id' => $user['id_user']]);
        }
        $userId = (int)$user['id_user'];
        $nom    = $user['nom'];
        $prenom = $user['prenom'];
    } else {
        $sql = "INSERT INTO utilisateur (nom, prenom, email, google_id, mdp, dateNaissance, sexe) 
                VALUES (:nom, :prenom, :email, :gid, NULL, NULL, 'non-precise')";
        $insert = $connexion->prepare($sql);
        $insert->execute([
            'nom'    => $nom,
            'prenom' => $prenom,
            'email'  => $email,
            'gid'    => $googleId
        ]);
        $userId = (int)$connexion->lastInsertId();
    }

    $_SESSION['user'] = [
        'id'     => $userId,
        'nom'    => $nom,
        'prenom' => $prenom,
        'email'  => $email
    ];
}

function suppUtilisateur(int $userId): bool {
    $connexion = Connexion();

    try {
        $connexion->beginTransaction();

        // 1. Supprimer les données liées dans les tables enfants
        $connexion->prepare("DELETE FROM parametres WHERE id_user = :userId")->execute(['userId' => $userId]);
        // Si d'autres tables ont une clé étrangère id_user (ex: appareils, seances, repas...), ajoute-les ici

        // 2. Supprimer l'utilisateur
        $stmt = $connexion->prepare("DELETE FROM utilisateur WHERE id_user = :userId");
        $succes = $stmt->execute(['userId' => $userId]);

        $connexion->commit();

        if ($succes) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION = [];
            session_destroy();
        }

        return $succes;
    } catch (PDOException $e) {
        $connexion->rollBack();
        return false;
    }
}

function modifierMdp(int $userId, string $mdp, string $nvMdp): ?string {
    $connexion = Connexion();

    $stmt = $connexion->prepare("SELECT mdp FROM utilisateur WHERE id_user = :id");
    $stmt->execute(['id' => $userId]);
    $user = $stmt->fetch();

    if (!$user || empty($user['mdp'])) {
        return "Ce compte est géré par Google et ne possède pas de mot de passe.";
    }

    if (!password_verify($mdp, $user['mdp'])) {
        return "Le mot de passe actuel est incorrect.";
    }

    if (
        strlen($nvMdp) < 8 ||
        !preg_match('/[a-z]/', $nvMdp) ||
        !preg_match('/[A-Z]/', $nvMdp) ||
        !preg_match('/[0-9]/', $nvMdp)
    ) {
        return "Le nouveau mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre.";
    }

    $nvMdpHash = password_hash($nvMdp, PASSWORD_DEFAULT);
    $update = $connexion->prepare("UPDATE utilisateur SET mdp = :mdp WHERE id_user = :id");
    $update->execute(['mdp' => $nvMdpHash, 'id' => $userId]);

    return null; // Succès (aucune erreur)
}

function modifierEmail(int $userId, string $nvEmail): ?string {
    $connexion = Connexion();

    $check = $connexion->prepare("SELECT id_user FROM utilisateur WHERE email = :email AND id_user != :id");
    $check->execute(['email' => $nvEmail, 'id' => $userId]);
    if ($check->fetch()) {
        return "Cette adresse email est déjà utilisée par un autre compte.";
    }

    $update = $connexion->prepare("UPDATE utilisateur SET email = :email WHERE id_user = :id");
    $update->execute(['email' => $nvEmail, 'id' => $userId]);

    return null; // Succès (aucune erreur)
}

function ajouterAppareil(int $userId, string $nomAppareil): void {
    $connexion = Connexion();

    $stmt = $connexion->prepare("INSERT INTO appareil (nom, id_user) VALUES (:nomAppareil, :userId)");
    $stmt->execute([
        'nomAppareil' => $nomAppareil,
        'userId'      => $userId
    ]);
}

function getAppareils(int $userId): array {
    $connexion = Connexion();

    $stmt = $connexion->prepare("SELECT id_appareil, nom FROM appareil WHERE id_user = :userId");
    $stmt->execute(['userId' => $userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCompteurPas(int $userId): int {
    $connexion = Connexion();
    $stmt = $connexion->prepare("SELECT compteurPas FROM parametres WHERE id_user = :userId");
    $stmt->execute(['userId' => $userId]);
    return (int) $stmt->fetchColumn();
}

function updateCompteurPas(int $userId): void {
    $connexion = Connexion();
    $stmt = $connexion->prepare("UPDATE parametres SET compteurPas = 1 - compteurPas WHERE id_user = :userId");
    $stmt->execute(['userId' => $userId]);
}

function suppAppareil(int $appareilId):void{
    $connexion = Connexion();
    $stmt = $connexion->prepare("DELETE FROM appareil WHERE id_appareil = :appareilId");
    $stmt->execute(['appareilId'=>$appareilId]);
}

function getLangage(int $userId): string {
    $connexion = Connexion();

    $stmt = $connexion->prepare("SELECT langue FROM parametres WHERE id_user = :userId");
    $stmt->execute(['userId' => $userId]);
    $langue = $stmt->fetchColumn();
    $stmt->closeCursor();

    return $langue ?: '';
}

function getNotifications(int $userId): array {
    $connexion = Connexion();

    $stmt = $connexion->prepare("
        SELECT notifHydratation, notifSeance, notifRepas 
        FROM parametres 
        WHERE id_user = :userId
    ");
    $stmt->execute(['userId' => $userId]);
    $notifs = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt->closeCursor();

    return $notifs ?: [
        'notifHydratation' => 0,
        'notifSeance'      => 0,
        'notifRepas'       => 0
    ];
}

function updateNotifications(int $userId, int $hydratation, int $seance, int $repas): void {
    $connexion = Connexion();

    $check = $connexion->prepare("SELECT id_param FROM parametres WHERE id_user = :userId");
    $check->execute(['userId' => $userId]);

    if ($check->fetch()) {
        $stmt = $connexion->prepare("
            UPDATE parametres 
            SET notifHydratation = :hydratation,
                notifSeance = :seance,
                notifRepas = :repas
            WHERE id_user = :userId
        ");
    } else {
        // Crée la ligne automatiquement si l'utilisateur n'en a pas encore
        $stmt = $connexion->prepare("
            INSERT INTO parametres (notifHydratation, notifSeance, notifRepas, langue, connectiviteMontre, connectiviteBalance, compteurPas, id_user)
            VALUES (:hydratation, :seance, :repas, 'fr', 0, 0, 0, :userId)
        ");
    }

    $stmt->execute([
        'hydratation' => $hydratation,
        'seance'      => $seance,
        'repas'       => $repas,
        'userId'      => $userId
    ]);
}

function addQuestion(int $userId, String $categorieQues, String $question): void{
    $questionFinal = $categorieQues . " : " . $question;
    $connexion = Connexion();

    $check = $connexion->prepare("SELECT id_param FROM parametres WHERE id_user = :userId");
    $check->execute(['userId' => $userId]);

    if($check->fetch()){
        $stmt = $connexion->prepare("
            UPDATE parametres 
            SET question = :question 
            WHERE id_user = :userId
        ");
    }else {
        $stmt = $connexion->prepare("
            INSERT INTO parametres (notifHydratation, notifSeance, notifRepas, langue, connectiviteMontre, connectiviteBalance, compteurPas, question, id_user)
            VALUES (0, 0, 0, 'fr', 0, 0, 0, :question, :userId)
        ");
    }

    $stmt->execute([
        'question' => $questionFinal,
        'userId'   => $userId
    ]);
}