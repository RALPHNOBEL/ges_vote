<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Administrateur - Plateforme de Vote</title>
    
    <!-- DaisyUI et Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.24/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Styles personnalisés -->
    <link rel="stylesheet" href="css/style.css">
    
    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    
    <!-- Navigation -->
    <div class="navbar navbar-custom">
        <div class="navbar-start">
            <a href="votes" class="btn btn-ghost text-xl text-white font-bold">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour
            </a>
        </div>
        <div class="navbar-center">
            <a class="btn btn-ghost text-xl text-white font-bold">
                <i class="fas fa-user-shield mr-2"></i>
                Administration
            </a>
        </div>
        <div class="navbar-end">
        </div>
    </div>

    <!-- Section de connexion -->
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div class="custom-card rounded-2xl p-8 fade-in">
                <!-- En-tête -->
                <div class="text-center mb-8">
                    <div class="icon-wrapper mx-auto mb-4 w-16 h-16 bg-red-100">
                        <i class="fas fa-shield-alt text-red-600 text-3xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">
                        Accès Administrateur
                    </h2>
                    <p class="text-gray-600">
                        Connectez-vous pour gérer la plateforme de vote
                    </p>
                </div>

                <!-- Formulaire de connexion -->
                <form id="admin-login-form" class="space-y-6" method="POST">
                    <!-- Nom d'utilisateur -->
                    <div>
                        <label for="nom_a" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2"></i>
                            Nom d'utilisateur
                        </label>
                        <input 
                            id="nom_a" 
                            name="nom_a" 
                            type="text" 
                            required 
                            class="input input-bordered form-control-custom w-full"
                            placeholder="Entrez votre nom d'utilisateur"
                        >
                    </div>

                    <!-- Mot de passe -->
                    <div>
                        <label for="pwd_a" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2"></i>
                            Mot de passe
                        </label>
                        <div class="relative">
                            <input 
                                id="pwd_a" 
                                name="pwd_a" 
                                type="password" 
                                required 
                                class="input input-bordered form-control-custom w-full pr-12"
                                placeholder="Entrez votre mot de passe"
                            >
                            <button 
                                type="button" 
                                id="toggle-password"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center"
                            >
                                <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Code de sécurité -->
                    <div>
                        <label for="email_a" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-key mr-2"></i>
                          email
                        </label>
                        <input 
                            id="email_a" 
                            name="email_a" 
                            type="text" 
                            required 
                            class="input input-bordered form-control-custom w-full"
                            placeholder="email de l utilisateur"
                        >
                    </div>

                 
                       
                    </div>

                    <!-- Bouton de connexion -->
                    <div>
                      
                            <div class="field">

                <input type="submit" value="SignUp" name="signup"class="btn btn-gradient w-full pulse-hover">
                            <i class="fas fa-sign-in-alt mr-2"></i>

            </div>
                       <br>
                         <div class="text-sm">
                           
                              <p> ete vous deja incris ? <a href=" <?=  PATH  ?> login" >class="link link-primary">connectez vous</a></p>
                            </a>
                    </div>

                    <!-- Alerte d'erreur -->
                    <div id="error-alert" class="alert alert-error alert-custom hidden">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span id="error-message">Identifiants incorrects</span>
                    </div>

                    <!-- Alerte de succès -->
                    <div id="success-alert" class="alert alert-success alert-custom hidden">
                        <i class="fas fa-check-circle"></i>
                        <span>Connexion réussie ! Redirection...</span>
                    </div>
                </form>

                <!-- Informations de sécurité -->
                <div class="mt-8 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-yellow-600 mt-1 mr-3"></i>
                        <div class="text-sm text-yellow-800">
                            <p class="font-medium mb-1">Accès sécurisé</p>
                            <p>Cette zone est réservée a l administrateurs autorisés. Toutes les connexions sont enregistrées et surveillées.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques de sécurité -->
            <div class="grid grid-cols-2 gap-4 mt-8">
                <div class="stat-custom text-center p-4">
                    <div class="stat-value text-white text-2xl font-bold">256</div>
                    <div class="stat-title text-white opacity-70 text-xs">Chiffrement Bit</div>
                </div>
                <div class="stat-custom text-center p-4">
                    <div class="stat-value text-white text-2xl font-bold">24/7</div>
                    <div class="stat-title text-white opacity-70 text-xs">Surveillance</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loader -->
    <div id="loader" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white p-8 rounded-2xl text-center">
            <div class="loader mx-auto mb-4"></div>
            <p class="text-gray-600">Vérification des identifiants...</p>
        </div>
    </div>

    <!-- Script JavaScript -->
    <script src="js/admin-login.js"></script>
</body>
</html>

