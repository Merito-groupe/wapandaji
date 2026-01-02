<?php
// 1. CONNEXION ET TRAITEMENT
require_once 'app/db.php'; 

 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom     = htmlspecialchars($_POST['name'] ?? '');
    $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $sujet   = htmlspecialchars($_POST['subject'] ?? '');
    $message  = htmlspecialchars($_POST['message'] ?? '');

    if (!empty($nom) && !empty($email) && !empty($message)) {
        try {
            $sql = "INSERT INTO messages_contact (nom, email, sujet, message) VALUES (:n, :e, :s, :m)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':n' => $nom, ':e' => $email, ':s' => $sujet, ':m' => $message]);

            $_SESSION['envoi_reussi'] = true;
            
            echo "<script>window.location.href='index.php?url=contact';</script>";
            exit;
        } catch (PDOException $e) {
            $erreur = "Erreur base de données.";
        }
    }
}
?>

<style>
    .contact-hero {
        position: relative;
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                    url('public/assets/img/bgactions.png') no-repeat center center;
        background-size: cover;
    }
    .contact-glass {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .modal-confirm {
        display: none; position: fixed; inset: 0; z-index: 9999;
        background: rgba(0,0,0,0.8); backdrop-filter: blur(5px);
        align-items: center; justify-content: center;
    }
    .modal-confirm.active { display: flex; }
    
    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }
    .scale-in { animation: scaleIn 0.3s ease-out forwards; }
</style>

<div id="successModal" class="modal-confirm <?= isset($_SESSION['envoi_reussi']) ? 'active' : '' ?>">
    <div class="bg-white p-10 rounded-[2.5rem] text-center max-w-sm w-[90%] shadow-2xl scale-in">
        <div class="w-16 h-16 bg-[#62b647] text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl shadow-lg shadow-green-200">
            <i class="fas fa-check"></i>
        </div>
        <h3 class="text-2xl font-black text-gray-800 uppercase italic mb-2">Message Reçu</h3>
        <p class="text-gray-500 text-sm mb-6">Vos informations ont été bien enregistrées dans notre base de données.</p>
        <button onclick="closeModal()" class="w-full py-4 bg-gray-900 text-white font-black uppercase text-xs rounded-xl hover:bg-black transition-colors">Fermer</button>
    </div>
</div>
<?php unset($_SESSION['envoi_reussi']); ?>

<section class="contact-hero py-16">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-black text-white mb-4 uppercase tracking-tighter">
            Contactez-<span class="text-[#62b647]">Nous</span>
        </h1>
        <p class="text-gray-200 max-w-xl mx-auto font-light leading-relaxed">
            Une question sur nos projets ou une envie de soutenir nos actions à Kalemie ? Notre équipe vous répond.
        </p>
    </div>
</section>

<section class="py-12 -mt-10">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="space-y-6">
                <div class="contact-glass p-8 rounded-[2.5rem] shadow-xl">
                    <h2 class="text-2xl font-black text-gray-800 mb-8 uppercase tracking-tight">Nos Coordonnées</h2>
                    
                    <div class="space-y-8">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-[#62b647] rounded-2xl flex items-center justify-center text-white shrink-0 shadow-lg shadow-green-900/20">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Bureau</p>
                                <p class="text-gray-700 font-bold leading-snug">Av. Kalemie, Quartier Industriel,<br>Kalemie, Prov. du Tanganyika</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-[#b54d03] rounded-2xl flex items-center justify-center text-white shrink-0 shadow-lg shadow-orange-900/20">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Téléphone</p>
                                <p class="text-gray-700 font-bold">+243 (0) 81 000 000 00</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white shrink-0 shadow-lg shadow-blue-900/20">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Email</p>
                                <p class="text-gray-700 font-bold">contact@votre-ong.org</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 pt-8 border-t border-gray-100 flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-[#62b647] hover:text-white transition-all"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-[#62b647] hover:text-white transition-all"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-[#62b647] hover:text-white transition-all"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white p-8 md:p-12 rounded-[2.5rem] shadow-xl border border-gray-100">
                    <h2 class="text-2xl font-black text-gray-800 mb-8 uppercase tracking-tight">Laissez un message</h2>
                    <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-gray-500 ml-2">Nom Complet</label>
                            <input type="text" name="name" required placeholder="Jean Mukendi" class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 outline-none focus:border-[#62b647] transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-gray-500 ml-2">Email</label>
                            <input type="email" name="email" required placeholder="votre@email.com" class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 outline-none focus:border-[#62b647] transition-all">
                        </div>
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-[10px] font-black uppercase text-gray-500 ml-2">Sujet</label>
                            <input type="text" name="subject" placeholder="Objet de votre message" class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 outline-none focus:border-[#62b647] transition-all">
                        </div>
                        <div class="md:col-span-2 space-y-2">
                            <label class="text-[10px] font-black uppercase text-gray-500 ml-2">Message</label>
                            <textarea name="message" rows="5" required placeholder="Écrivez ici votre message..." class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 outline-none focus:border-[#62b647] transition-all resize-none"></textarea>
                        </div>
                        <div class="md:col-span-2 pt-4">
                            <button type="submit" class="w-full md:w-auto px-10 py-4 bg-[#62b647] text-white font-black uppercase text-xs tracking-widest rounded-2xl shadow-lg hover:scale-105 transition-all">
                                Envoyer le Message <i class="fas fa-paper-plane ml-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="h-[400px] w-full bg-gray-200 mt-12 grayscale">
    <iframe class="w-full h-full border-0" 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15886.666666666666!2d29.183333!3d-5.916667!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1976000000000001%3A0x0000000000000000!2sKalemie%2C%20Congo-Kinshasa!5e0!3m2!1sfr!2sfr!4v1625000000000" 
            allowfullscreen="" loading="lazy"></iframe>
</section>

<script>
    function closeModal() {
        document.getElementById('successModal').classList.remove('active');
    }
</script>