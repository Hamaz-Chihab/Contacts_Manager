// Exemple : confirmation avant suppression
document.addEventListener('DOMContentLoaded', () => { //attend que toute la page soit chargée avant d’exécuter le script.
    const deleteLinks = document.querySelectorAll('a.delete-link');
    deleteLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            if (!confirm('Voulez-vous vraiment supprimer ce contact ?')) {
                e.preventDefault();
            }
        });
    });
});