// Configuration de l'application
const CONFIG = {
    API_BASE_URL: 'api/',
    PIECES_REQUISES: [
        'Acte de naissance',
        'Relevé de notes L1',
        'Relevé de notes L2',
        'Relevé de notes L3',
        'Attestation de réussite'
    ]
};

// Classe principale de l'application
class DiplomationApp {
    constructor() {
        this.etudiants = [];
        this.currentPage = 'dashboard';
        this.init();
    }

    // Initialisation de l'application
    init() {
        this.setupEventListeners();
        this.loadEtudiants();
        this.showPage('dashboard');
    }

    // Configuration des écouteurs d'événements
    setupEventListeners() {
        // Navigation
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const page = e.target.closest('.nav-link').dataset.page;
                this.showPage(page);
            });
        });

        // Formulaire d'ajout d'étudiant
        document.getElementById('add-student-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.addEtudiant();
        });

        // Formulaire d'édition d'étudiant
        document.getElementById('edit-student-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.updateEtudiant();
        });

        // Formulaire d'upload de PDF
        document.getElementById('upload-piece-form').addEventListener('submit', (e) => {
            e.preventDefault();
            this.uploadPdf();
        });

        // Recherche
        document.getElementById('search-etudiants').addEventListener('input', (e) => {
            this.searchEtudiants(e.target.value);
        });

        // Modals
        document.querySelectorAll('.close').forEach(closeBtn => {
            closeBtn.addEventListener('click', () => {
                this.closeAllModals();
            });
        });

        // Fermeture des modals en cliquant à l'extérieur
        window.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal')) {
                this.closeAllModals();
            }
        });
    }

    // Affichage des pages
    showPage(pageName) {
        // Masquer toutes les pages
        document.querySelectorAll('.page').forEach(page => {
            page.classList.remove('active');
        });

        // Désactiver tous les liens de navigation
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
        });

        // Afficher la page demandée
        document.getElementById(pageName).classList.add('active');
        document.querySelector(`[data-page="${pageName}"]`).classList.add('active');

        this.currentPage = pageName;
        this.updatePageContent();
        this.updateBreadcrumb(pageName);
    }

    // Mise à jour du contenu de la page
    updatePageContent() {
        switch (this.currentPage) {
            case 'dashboard':
                this.updateDashboard();
                break;
            case 'etudiants':
                this.displayEtudiants();
                break;
            case 'complets':
                this.displayComplets();
                break;
            case 'incomplets':
                this.displayIncomplets();
                break;
        }
    }

    // Mise à jour du fil d'Ariane
    updateBreadcrumb(pageName) {
        const pageTitles = {
            'dashboard': 'Tableau de bord',
            'etudiants': 'Gestion des étudiants',
            'complets': 'Dossiers complets',
            'incomplets': 'Dossiers incomplets',
            'ajouter': 'Nouvel étudiant'
        };

        const currentPageElement = document.getElementById('current-page');
        if (currentPageElement && pageTitles[pageName]) {
            currentPageElement.textContent = pageTitles[pageName];
        }
    }

    // Chargement des étudiants depuis l'API
    async loadEtudiants() {
        try {
            const response = await fetch(`${CONFIG.API_BASE_URL}etudiants.php`);
            if (response.ok) {
                const result = await response.json();
                if (result.success) {
                    this.etudiants = result.data;
                    this.updatePageContent();
                } else {
                    throw new Error(result.message || 'Erreur lors du chargement des étudiants');
                }
            } else {
                throw new Error('Erreur lors du chargement des étudiants');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification('Erreur lors du chargement des données', 'error');
        }
    }

    // Mise à jour du tableau de bord
    updateDashboard() {
        const total = this.etudiants.length;
        const complets = this.etudiants.filter(e => this.isDossierComplet(e)).length;
        const incomplets = total - complets;

        document.getElementById('total-etudiants').textContent = total;
        document.getElementById('dossiers-complets').textContent = complets;
        document.getElementById('dossiers-incomplets').textContent = incomplets;

        // Afficher les étudiants récents
        this.displayRecentStudents();
    }

    // Affichage des étudiants récents
    displayRecentStudents() {
        const recentStudents = this.etudiants.slice(0, 6);
        const container = document.getElementById('recent-students-list');
        
        if (recentStudents.length === 0) {
            container.innerHTML = '<p class="no-data">Aucun étudiant enregistré</p>';
            return;
        }

        container.innerHTML = recentStudents.map(etudiant => 
            this.createStudentCard(etudiant)
        ).join('');
    }

    // Affichage de tous les étudiants
    displayEtudiants() {
        const container = document.getElementById('etudiants-list');
        
        if (this.etudiants.length === 0) {
            container.innerHTML = '<p class="no-data">Aucun étudiant enregistré</p>';
            return;
        }

        const tableHTML = `
            <div class="table-header">
                <div>Nom et Prénom</div>
                <div>Matricule</div>
                <div>Sexe</div>
                <div>Date de naissance</div>
                <div>Statut</div>
                <div>Actions</div>
            </div>
            ${this.etudiants.map(etudiant => this.createTableRow(etudiant)).join('')}
        `;
        
        container.innerHTML = tableHTML;
    }

    // Affichage des dossiers complets
    displayComplets() {
        const complets = this.etudiants.filter(e => this.isDossierComplet(e));
        const container = document.getElementById('complets-list');
        
        document.getElementById('count-complets').textContent = complets.length;

        if (complets.length === 0) {
            container.innerHTML = '<p class="no-data">Aucun dossier complet</p>';
            return;
        }

        container.innerHTML = complets.map(etudiant => 
            this.createStudentCard(etudiant)
        ).join('');
    }

    // Affichage des dossiers incomplets
    displayIncomplets() {
        const incomplets = this.etudiants.filter(e => !this.isDossierComplet(e));
        const container = document.getElementById('incomplets-list');
        
        document.getElementById('count-incomplets').textContent = incomplets.length;

        if (incomplets.length === 0) {
            container.innerHTML = '<p class="no-data">Tous les dossiers sont complets</p>';
            return;
        }

        container.innerHTML = incomplets.map(etudiant => 
            this.createStudentCard(etudiant, true)
        ).join('');
    }

    // Création d'une carte étudiant
    createStudentCard(etudiant, showMissingPieces = false) {
        const isComplet = this.isDossierComplet(etudiant);
        const statusClass = isComplet ? 'status-complete' : 'status-incomplete';
        const statusText = isComplet ? 'Complet' : 'Incomplet';
        const statusIcon = isComplet ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle';

        let missingPiecesHTML = '';
        if (showMissingPieces && !isComplet) {
            const missingPieces = this.getMissingPieces(etudiant);
            missingPiecesHTML = `
                <div class="missing-pieces">
                    <strong>Pièces manquantes :</strong>
                    <ul>
                        ${missingPieces.map(piece => `<li>${piece}</li>`).join('')}
                    </ul>
                </div>
            `;
        }

        return `
            <div class="student-card" onclick="app.showStudentDetails(${etudiant.id})">
                <div class="student-header">
                    <div class="student-name">${etudiant.nom} ${etudiant.prenom}</div>
                    <div class="student-matricule">${etudiant.matricule}</div>
                </div>
                <div class="student-body">
                    <div class="student-info">
                        <div class="student-info-item">
                            <span class="student-info-label">Sexe:</span>
                            <span class="student-info-value">${etudiant.sexe === 'M' ? 'Masculin' : 'Féminin'}</span>
                        </div>
                        <div class="student-info-item">
                            <span class="student-info-label">Date de naissance:</span>
                            <span class="student-info-value">${this.formatDate(etudiant.date_naissance)}</span>
                        </div>
                        <div class="student-info-item">
                            <span class="student-info-label">Lieu de naissance:</span>
                            <span class="student-info-value">${etudiant.lieu_naissance}</span>
                        </div>
                    </div>
                    <div class="student-status ${statusClass}">
                        <i class="${statusIcon}"></i>
                        ${statusText}
                    </div>
                    ${missingPiecesHTML}
                </div>
            </div>
        `;
    }

    // Création d'une ligne de tableau
    createTableRow(etudiant) {
        const isComplet = this.isDossierComplet(etudiant);
        const statusClass = isComplet ? 'status-complete' : 'status-incomplete';
        const statusText = isComplet ? 'Complet' : 'Incomplet';

        return `
            <div class="table-row">
                <div>${etudiant.nom} ${etudiant.prenom}</div>
                <div>${etudiant.matricule}</div>
                <div>${etudiant.sexe === 'M' ? 'Masculin' : 'Féminin'}</div>
                <div>${this.formatDate(etudiant.date_naissance)}</div>
                <div><span class="student-status ${statusClass}">${statusText}</span></div>
                <div class="student-actions">
                    <button class="btn btn-sm btn-primary" onclick="app.showStudentDetails(${etudiant.id})">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-warning" onclick="app.editStudent(${etudiant.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="app.deleteStudent(${etudiant.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    }

    // Ajout d'un étudiant
    async addEtudiant() {
        const form = document.getElementById('add-student-form');
        const formData = new FormData(form);

        try {
            const response = await fetch(`${CONFIG.API_BASE_URL}etudiants.php`, {
                method: 'POST',
                body: formData
            });

            if (response.ok) {
                const result = await response.json();
                if (result.success) {
                    this.showNotification('Étudiant ajouté avec succès', 'success');
                    form.reset();
                    this.loadEtudiants();
                } else {
                    throw new Error(result.message || 'Erreur lors de l\'ajout');
                }
            } else {
                throw new Error('Erreur lors de l\'ajout');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification(error.message, 'error');
        }
    }

    // Mise à jour d'un étudiant
    async updateEtudiant() {
        const form = document.getElementById('edit-student-form');
        const formData = new FormData(form);
        const id = formData.get('id');

        try {
            const response = await fetch(`${CONFIG.API_BASE_URL}etudiants.php?id=${id}`, {
                method: 'PUT',
                body: formData
            });

            if (response.ok) {
                const result = await response.json();
                if (result.success) {
                    this.showNotification('Étudiant mis à jour avec succès', 'success');
                    this.closeAllModals();
                    this.loadEtudiants();
                } else {
                    throw new Error(result.message || 'Erreur lors de la mise à jour');
                }
            } else {
                throw new Error('Erreur lors de la mise à jour');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification(error.message, 'error');
        }
    }

    // Suppression d'un étudiant
    async deleteStudent(id) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')) {
            return;
        }

        try {
            const response = await fetch(`${CONFIG.API_BASE_URL}etudiants.php?id=${id}`, {
                method: 'DELETE'
            });

            if (response.ok) {
                const result = await response.json();
                if (result.success) {
                    this.showNotification('Étudiant supprimé avec succès', 'success');
                    this.closeAllModals();
                    this.loadEtudiants();
                } else {
                    throw new Error(result.message || 'Erreur lors de la suppression');
                }
            } else {
                throw new Error('Erreur lors de la suppression');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification(error.message, 'error');
        }
    }

    // Affichage des détails d'un étudiant
    showStudentDetails(id) {
        const etudiant = this.etudiants.find(e => e.id == id);
        if (!etudiant) return;

        const modal = document.getElementById('student-modal');
        const modalTitle = document.getElementById('modal-title');
        const studentDetails = document.getElementById('student-details');
        const piecesList = document.getElementById('pieces-list');

        modalTitle.textContent = `${etudiant.nom} ${etudiant.prenom}`;

        studentDetails.innerHTML = `
            <div class="student-info">
                <div class="student-info-item">
                    <span class="student-info-label">Matricule:</span>
                    <span class="student-info-value">${etudiant.matricule}</span>
                </div>
                <div class="student-info-item">
                    <span class="student-info-label">Sexe:</span>
                    <span class="student-info-value">${etudiant.sexe === 'M' ? 'Masculin' : 'Féminin'}</span>
                </div>
                <div class="student-info-item">
                    <span class="student-info-label">Date de naissance:</span>
                    <span class="student-info-value">${this.formatDate(etudiant.date_naissance)}</span>
                </div>
                <div class="student-info-item">
                    <span class="student-info-label">Lieu de naissance:</span>
                    <span class="student-info-value">${etudiant.lieu_naissance}</span>
                </div>
            </div>
        `;

        // Affichage des pièces avec gestion des PDF
        piecesList.innerHTML = CONFIG.PIECES_REQUISES.map(piece => {
            const isPresent = this.hasPiece(etudiant, piece);
            const statusClass = isPresent ? 'piece-present' : 'piece-absent';
            const statusIcon = isPresent ? 'fas fa-check' : 'fas fa-times';
            const statusText = isPresent ? 'Présente' : 'Absente';

            let actionButtons = '';
            if (isPresent) {
                actionButtons = `
                    <button class="btn-view-pdf" onclick="app.viewPdf(${etudiant.id}, '${piece}')">
                        <i class="fas fa-eye"></i> Voir PDF
                    </button>
                    <button class="btn-remove-pdf" onclick="app.removePdf(${etudiant.id}, '${piece}')">
                        <i class="fas fa-trash"></i> Supprimer
                    </button>
                `;
            } else {
                actionButtons = `
                    <button class="btn-upload-pdf" onclick="app.showUploadModal(${etudiant.id}, '${piece}', '${etudiant.nom} ${etudiant.prenom}')">
                        <i class="fas fa-upload"></i> Upload PDF
                    </button>
                `;
            }

            return `
                <div class="piece-item ${isPresent ? 'file-uploaded' : ''}">
                    <span class="piece-name">${piece}</span>
                    <div class="piece-status">
                        <i class="${statusIcon} ${statusClass}"></i>
                        <span class="${statusClass}">${statusText}</span>
                        <div class="piece-actions">
                            ${actionButtons}
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        // Configuration des boutons d'action
        document.getElementById('edit-student-btn').onclick = () => this.editStudent(id);
        document.getElementById('delete-student-btn').onclick = () => this.deleteStudent(id);

        modal.style.display = 'block';
    }

    // Édition d'un étudiant
    editStudent(id) {
        const etudiant = this.etudiants.find(e => e.id == id);
        if (!etudiant) return;

        // Remplir le formulaire d'édition
        document.getElementById('edit-id').value = etudiant.id;
        document.getElementById('edit-nom').value = etudiant.nom;
        document.getElementById('edit-prenom').value = etudiant.prenom;
        document.getElementById('edit-matricule').value = etudiant.matricule;
        document.getElementById('edit-sexe').value = etudiant.sexe;
        document.getElementById('edit-date_naissance').value = etudiant.date_naissance;
        document.getElementById('edit-lieu_naissance').value = etudiant.lieu_naissance;

        // Fermer le modal de détails et ouvrir le modal d'édition
        this.closeAllModals();
        document.getElementById('edit-modal').style.display = 'block';
    }

    // Afficher le modal d'upload
    showUploadModal(etudiantId, pieceName, studentName) {
        document.getElementById('upload-etudiant-id').value = etudiantId;
        document.getElementById('upload-piece-name').value = pieceName;
        document.getElementById('upload-piece-display').textContent = pieceName;
        document.getElementById('upload-student-display').textContent = studentName;
        
        document.getElementById('upload-modal').style.display = 'block';
    }

    // Upload d'un fichier PDF
    async uploadPdf() {
        const form = document.getElementById('upload-piece-form');
        const formData = new FormData(form);

        try {
            const response = await fetch(`${CONFIG.API_BASE_URL}upload_piece.php`, {
                method: 'POST',
                body: formData
            });

            if (response.ok) {
                const result = await response.json();
                if (result.success) {
                    this.showNotification('PDF uploadé avec succès - Pièce marquée comme présente', 'success');
                    this.closeAllModals();
                    this.loadEtudiants();
                    // Recharger les détails si le modal est ouvert
                    const studentModal = document.getElementById('student-modal');
                    if (studentModal.style.display === 'block') {
                        const etudiantId = document.getElementById('upload-etudiant-id').value;
                        this.showStudentDetails(parseInt(etudiantId));
                    }
                } else {
                    throw new Error(result.message || 'Erreur lors de l\'upload');
                }
            } else {
                throw new Error('Erreur lors de l\'upload');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification(error.message, 'error');
        }
    }

    // Consulter un fichier PDF
    viewPdf(etudiantId, pieceName) {
        const url = `${CONFIG.API_BASE_URL}upload_piece.php?etudiant_id=${etudiantId}&piece_name=${encodeURIComponent(pieceName)}`;
        window.open(url, '_blank');
    }

    // Supprimer un fichier PDF
    async removePdf(etudiantId, pieceName) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer ce fichier PDF ? La pièce sera marquée comme absente.')) {
            return;
        }

        try {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('etudiant_id', etudiantId);
            formData.append('piece_name', pieceName);

            const response = await fetch(`${CONFIG.API_BASE_URL}upload_piece.php`, {
                method: 'POST',
                body: formData
            });

            if (response.ok) {
                const result = await response.json();
                if (result.success) {
                    this.showNotification('PDF supprimé avec succès - Pièce marquée comme absente', 'success');
                    this.loadEtudiants();
                    // Recharger les détails si le modal est ouvert
                    const studentModal = document.getElementById('student-modal');
                    if (studentModal.style.display === 'block') {
                        this.showStudentDetails(etudiantId);
                    }
                } else {
                    throw new Error(result.message || 'Erreur lors de la suppression');
                }
            } else {
                throw new Error('Erreur lors de la suppression');
            }
        } catch (error) {
            console.error('Erreur:', error);
            this.showNotification(error.message, 'error');
        }
    }

    // Recherche d'étudiants
    searchEtudiants(query) {
        const filtered = this.etudiants.filter(etudiant => 
            etudiant.nom.toLowerCase().includes(query.toLowerCase()) ||
            etudiant.prenom.toLowerCase().includes(query.toLowerCase()) ||
            etudiant.matricule.toLowerCase().includes(query.toLowerCase())
        );

        const container = document.getElementById('etudiants-list');
        
        if (filtered.length === 0) {
            container.innerHTML = '<p class="no-data">Aucun étudiant trouvé</p>';
            return;
        }

        const tableHTML = `
            <div class="table-header">
                <div>Nom et Prénom</div>
                <div>Matricule</div>
                <div>Sexe</div>
                <div>Date de naissance</div>
                <div>Statut</div>
                <div>Actions</div>
            </div>
            ${filtered.map(etudiant => this.createTableRow(etudiant)).join('')}
        `;
        
        container.innerHTML = tableHTML;
    }

    // Vérification si un dossier est complet
    isDossierComplet(etudiant) {
        return CONFIG.PIECES_REQUISES.every(piece => this.hasPiece(etudiant, piece));
    }

    // Vérification si un étudiant a une pièce
    hasPiece(etudiant, pieceName) {
        return etudiant.pieces && etudiant.pieces.includes(pieceName);
    }

    // Obtention des pièces manquantes
    getMissingPieces(etudiant) {
        return CONFIG.PIECES_REQUISES.filter(piece => !this.hasPiece(etudiant, piece));
    }

    // Fermeture de tous les modals
    closeAllModals() {
        document.querySelectorAll('.modal').forEach(modal => {
            modal.style.display = 'none';
        });
    }

    // Affichage de notifications
    showNotification(message, type = 'info') {
        // Créer l'élément de notification
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                <span>${message}</span>
            </div>
        `;

        // Ajouter au DOM
        document.body.appendChild(notification);

        // Animation d'entrée
        setTimeout(() => notification.classList.add('show'), 100);

        // Suppression automatique
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Formatage de date
    formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('fr-FR');
    }
}

// Styles pour les notifications
const notificationStyles = `
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        padding: 1rem 1.5rem;
        z-index: 10000;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        max-width: 400px;
    }

    .notification.show {
        transform: translateX(0);
    }

    .notification-content {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .notification-success {
        border-left: 4px solid #10b981;
    }

    .notification-success i {
        color: #10b981;
    }

    .notification-error {
        border-left: 4px solid #ef4444;
    }

    .notification-error i {
        color: #ef4444;
    }

    .notification-info {
        border-left: 4px solid #3b82f6;
    }

    .notification-info i {
        color: #3b82f6;
    }

    .no-data {
        text-align: center;
        color: #64748b;
        font-style: italic;
        padding: 2rem;
    }

    .missing-pieces {
        margin-top: 1rem;
        padding: 1rem;
        background: #fef3c7;
        border-radius: 8px;
        border-left: 4px solid #f59e0b;
    }

    .missing-pieces ul {
        margin: 0.5rem 0 0 1rem;
        color: #92400e;
    }

    .missing-pieces li {
        margin-bottom: 0.25rem;
    }
`;

// Ajouter les styles de notification au DOM
const styleSheet = document.createElement('style');
styleSheet.textContent = notificationStyles;
document.head.appendChild(styleSheet);

// Initialisation de l'application
const app = new DiplomationApp();

// Fonction globale pour fermer les modals
function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
} 