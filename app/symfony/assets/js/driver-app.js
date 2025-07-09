document.addEventListener('DOMContentLoaded', function () {
	const driver = window.driver.js.driver;
	const driverObj = driver({
		showProgress: true,
		animate: true,
		allowClose: true,
		overlayClickNext: false,
		steps: [
			{
				element: ".entite-name",
				popover: {
					title: "Bienvenue",
					description: "Bienvenue sur votre tableau de bord. Découvrez les fonctionnalités essentielles pour gérer votre église."
				}
			},
			{
				element: "#menu-dashboard",
				popover: {
					title: "Tableau de bord",
					description: "Vue d'ensemble de l'activité de votre église : membres, dons, groupes, réunions, etc."
				}
			},
			{
				element: "#menu-members",
				popover: {
					title: "Gestion des membres",
					description: "Liste et fiches détaillées de vos membres avec rôles et informations importantes."
				}
			},
			{
				element: "#menu-groups",
				popover: {
					title: "Groupes",
					description: "Créez et gérez les groupes de prière, ministères, ou tout autre sous-ensemble."
				}
			},
			{
				element: "#menu-budget",
				popover: {
					title: "Budget",
					description: "Suivez les dépenses, entrées, et prévisions budgétaires de l’église."
				}
			},
			{
				element: "#menu-worship",
				popover: {
					title: "Culte",
					description: "Planifiez et suivez les cultes, prédications, louanges et intervenants."
				}
			},
			{
				element: "#menu-donation",
				popover: {
					title: "Dons",
					description: "Historique et gestion des dons faits à l’église."
				}
			},
			{
				element: "#menu-invite",
				popover: {
					title: "Invitations",
					description: "Générez des liens pour inviter de nouveaux membres à rejoindre l’espace."
				}
			},
			{
				element: "#menu-availability",
				popover: {
					title: "Disponibilités",
					description: "Déclarez vos disponibilités pour les réunions, cultes et événements."
				}
			},
			{
				element: "#menu-meeting",
				popover: {
					title: "Réunions",
					description: "Consultez ou créez des réunions avec les membres et les équipes."
				}
			},
			{
				element: "#menu-department",
				popover: {
					title: "Départements",
					description: "Organisez l’église en départements (musique, accueil, technique, etc.)."
				}
			}
		]
	});
	
	if (!localStorage.getItem('hasSeenTour')) {
		driverObj.drive();
		localStorage.setItem('hasSeenTour', 'true');
	}
});