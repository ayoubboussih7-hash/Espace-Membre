
<?php
require_once "config/database.php";

$sql = "SELECT * FROM formations";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$formation = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte | Espace Membre</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-950 text-white flex items-center justify-center p-5">

    <main class="w-full max-w-lg">

        <div class="text-center mb-8">
            <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-indigo-600 flex items-center justify-center text-2xl font-bold">
                EM
            </div>

            <h1 class="text-3xl font-bold tracking-tight">
                Créer un compte
            </h1>

            <p class="text-slate-400 mt-2">
                Rejoignez votre espace membre
            </p>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-7 shadow-2xl">

            <form action="" method="POST" class="space-y-5">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">
                            Nom
                        </label>

                        <input
                            type="text"
                            name="nom"
                            placeholder="Votre nom"
                            required
                            class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">
                            Prénom
                        </label>

                        <input
                            type="text"
                            name="prenom"
                            placeholder="Votre prénom"
                            required
                            class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition"
                        >
                    </div>

                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Adresse email
                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="exemple@email.com"
                        required
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Formation
                    </label>

                    <select
                        name="formation_id"
                        required
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-slate-300 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition"
                    >
                       <?php foreach ($formation as $forme): ?>
                         <option value="<?= $forme['id'] ?>">
                           <?= htmlspecialchars($forme['nom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Mot de passe
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Minimum 8 caractères"
                        minlength="8"
                        required
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Confirmer le mot de passe
                    </label>

                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Confirmez votre mot de passe"
                        minlength="8"
                        required
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-500 active:scale-[0.98] transition rounded-xl py-3 font-semibold shadow-lg shadow-indigo-600/20"
                >
                    Créer mon compte
                </button>

            </form>

            <div class="border-t border-slate-800 mt-6 pt-6 text-center">
                <p class="text-sm text-slate-400">
                    Vous avez déjà un compte ?
                    <a href="login.php" class="text-indigo-400 hover:text-indigo-300 font-semibold transition">
                        Se connecter
                    </a>
                </p>
            </div>

        </div>

        <p class="text-center text-xs text-slate-600 mt-6">
            © 2026 Espace Membre. Tous droits réservés.
        </p>

    </main>

</body>
</html>
