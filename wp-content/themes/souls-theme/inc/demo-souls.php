<?php
/**
 * Données de démonstration : six Âmes originales.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function souls_demo_data() {
	return array(
		array(
			'name'       => 'Isolde Marchenoir',
			'slug'       => 'isolde-marchenoir',
			'role'       => 'Arcaniste',
			'faction'    => 'Ordre de l\'Aube',
			'tagline'    => 'Elle lit l\'avenir dans la fumée des usines.',
			'color'      => '#6fe3d0',
			'force'      => 4,
			'mobilite'   => 5,
			'arcane'     => 9,
			'difficulte' => 3,
			'abilities'  => array(
				array( 'Encre Prophétique', 'Trace un glyphe au sol qui révèle et ralentit les ennemis.' ),
				array( 'Fumée Liseuse', 'Se dissout en vapeur et réapparaît quelques mètres plus loin.' ),
				array( 'Pacte de Minuit', 'Lie deux ennemis : les dégâts subis par l\'un frappent l\'autre.' ),
				array( 'Le Dernier Feuillet', 'Ultime. Arrête le temps dans une zone pendant 2 secondes.' ),
			),
			'lore'       => 'Ancienne correctrice au quotidien Le Veilleur, Isolde a découvert qu\'un mot sur mille, imprimé à l\'encre de la Rotative n°7, se réalisait le lendemain. Depuis, elle traque les phrases qui n\'auraient jamais dû être écrites.',
		),
		array(
			'name'       => 'Docteur Vesper',
			'slug'       => 'docteur-vesper',
			'role'       => 'Soutien',
			'faction'    => 'Ordre de l\'Aube',
			'tagline'    => 'Ses remèdes guérissent. Ses honoraires, moins.',
			'color'      => '#9fd36b',
			'force'      => 3,
			'mobilite'   => 4,
			'arcane'     => 7,
			'difficulte' => 2,
			'abilities'  => array(
				array( 'Élixir Ambré', 'Lance une fiole qui soigne les alliés touchés.' ),
				array( 'Saignée', 'Draine la vitalité d\'un ennemi pour soigner Vesper.' ),
				array( 'Clinique Ambulante', 'Déploie une lanterne qui régénère les alliés à proximité.' ),
				array( 'Ordonnance Interdite', 'Ultime. Ressuscite un allié tombé avec la moitié de sa vie.' ),
			),
			'lore'       => 'Radié de l\'Ordre des médecins pour avoir soigné un mort, Vesper tient cabinet au sous-sol d\'un salon de barbier. On dit qu\'il garde dans des bocaux les dernières respirations de ses patients.',
		),
		array(
			'name'       => 'Basile Ferrand',
			'slug'       => 'basile-ferrand',
			'role'       => 'Colosse',
			'faction'    => 'Maison du Crépuscule',
			'tagline'    => 'Docker le jour. Mur de fonte la nuit.',
			'color'      => '#e0a24a',
			'force'      => 9,
			'mobilite'   => 3,
			'arcane'     => 2,
			'difficulte' => 1,
			'abilities'  => array(
				array( 'Crochet de Quai', 'Attire un ennemi vers Basile avec une chaîne rouillée.' ),
				array( 'Coque de Fonte', 'Réduit tous les dégâts subis pendant 4 secondes.' ),
				array( 'Charge du Port', 'Fonce en ligne droite et projette les ennemis.' ),
				array( 'Marée Noire', 'Ultime. Frappe le sol, étourdit et repousse tout autour de lui.' ),
			),
			'lore'       => 'Un soir de brouillard, un cargo sans équipage a accosté au quai 13. Basile est le seul à en être ressorti. Depuis, sa peau sonne comme une coque quand on la frappe.',
		),
		array(
			'name'       => 'Nyx Halloran',
			'slug'       => 'nyx-halloran',
			'role'       => 'Ombre',
			'faction'    => 'Maison du Crépuscule',
			'tagline'    => 'Personne ne l\'a vue entrer. Personne ne la verra sortir.',
			'color'      => '#b48cff',
			'force'      => 6,
			'mobilite'   => 9,
			'arcane'     => 5,
			'difficulte' => 3,
			'abilities'  => array(
				array( 'Pas de Velours', 'Devient invisible tant qu\'elle ne frappe pas.' ),
				array( 'Lame de Réverbère', 'Bondit sur une cible et inflige des dégâts critiques dans le dos.' ),
				array( 'Toits de Minuit', 'S\'accroche à une façade et glisse le long des corniches.' ),
				array( 'Grand Vol', 'Ultime. Dérobe l\'âme d\'un ennemi affaibli et récupère ses Souls.' ),
			),
			'lore'       => 'Monte-en-l\'air de génie, Nyx a cambriolé un jour le coffre d\'un prêteur sur gages qui n\'acceptait que des âmes en garantie. Elle en a gardé une. Ou c\'est peut-être l\'inverse.',
		),
		array(
			'name'       => 'Ottilie Brume',
			'slug'       => 'ottilie-brume',
			'role'       => 'Tireuse',
			'faction'    => 'Ordre de l\'Aube',
			'tagline'    => 'Une balle. Une âme. Jamais de deuxième essai.',
			'color'      => '#ff7a59',
			'force'      => 8,
			'mobilite'   => 5,
			'arcane'     => 3,
			'difficulte' => 2,
			'abilities'  => array(
				array( 'Coup d\'Éclair', 'Un tir chargé qui transperce plusieurs ennemis alignés.' ),
				array( 'Fusée de Détresse', 'Révèle une large zone pendant quelques secondes.' ),
				array( 'Repli Tactique', 'Saute en arrière en posant un piège à ressort.' ),
				array( 'Plomb Consacré', 'Ultime. Une balle à portée infinie qui ignore les armures.' ),
			),
			'lore'       => 'Championne de tir de la foire de 1923, Ottilie a perdu son œil gauche en visant un spectre. Celui qu\'elle porte aujourd\'hui est en verre soufflé, et il voit à travers les murs.',
		),
		array(
			'name'       => 'Comte Ashgrave',
			'slug'       => 'comte-ashgrave',
			'role'       => 'Invocateur',
			'faction'    => 'Maison du Crépuscule',
			'tagline'    => 'Son orchestre ne joue que pour les défunts.',
			'color'      => '#ff5f8a',
			'force'      => 5,
			'mobilite'   => 3,
			'arcane'     => 8,
			'difficulte' => 3,
			'abilities'  => array(
				array( 'Premier Violon', 'Invoque un musicien spectral qui harcèle les ennemis.' ),
				array( 'Crescendo', 'Chaque invocation active augmente les dégâts du Comte.' ),
				array( 'Valse Funèbre', 'Échange sa position avec l\'une de ses invocations.' ),
				array( 'Requiem', 'Ultime. Tout l\'orchestre surgit et joue jusqu\'à la dernière note.' ),
			),
			'lore'       => 'Le Théâtre Ashgrave a brûlé pendant la première d\'une symphonie inachevée. Le Comte n\'a jamais quitté sa loge. Chaque nuit, il recrute de nouveaux musiciens parmi ceux qui n\'ont plus de cœur à battre.',
		),
	);
}
