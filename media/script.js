    // Auf 'true' setzen, wenn News da sind, auf 'false', wenn keine News da sind.
const showNews = true;

document.addEventListener("DOMContentLoaded", () => {
    const eventBox = document.getElementById("event-box");
    const bientotTag = document.getElementById("bientot-tag");

    if (!showNews) {
        if (eventBox) eventBox.style.display = "none";
        if (bientotTag) bientotTag.style.display = "none";
    }
    
    // Direct click handler for event-box
    if (eventBox) {
        eventBox.addEventListener("click", (e) => {
            // Popup nur bei aktivem "plus d'informations" (showPopup) und nicht annulliert
            if (window.kirbyEventData?.annule || !window.kirbyEventData?.showPopup) return;
            e.preventDefault();
            e.stopPropagation();
            openEvent();
        });
    }
});

let currentArtistImages = []; // Eigene Liste für Artist-Bilder
let currentArtistImgIndex = 0;

let currentGalleryImages = [];
let currentImgIndex = 0;
let currentArchiveId = null; // Track current archive/performance ID



// ---------------------------
// 1. Artist-Datenbank
// ---------------------------
const artistData = {
    "Hugo Ferretto": {
       text: "<div style='margin-bottom: 12px;'>En avançant dans ma recherche certaines questions reviennent constamment. La construction de la peinture place le regardeur. La construction perspective de la <strong>Renaissance</strong> le fait advenir comme unique sujet. Qu’en est-il s’il n’y a plus de représentation ? Si la peinture est abstraite ? Où se place le sujet de la peinture abstraite autant dans l’espace réel que sur la toile ?</div><div style='margin-bottom: 12px;'>Devant chaque tableau s’opère un jeu à trois variantes : ce qui est peint, sa position dans l’espace, la place que cela donne au regardeur. Pour faciliter la sensation de projection, j’ai d’abord peint des débuts d’espaces (sols, murs, plans), devenus ensuite des pans colorés et des formes géométriques, jusqu’au lieu coloré absolu : le <strong>monochrome</strong>.</div><div style='margin-bottom: 12px;'>La condition de regard m’intéresse plus que le sujet. Je fais dialoguer un monochrome, agissant comme point focal, et un schéma numérique qui paraphrase la situation de la peinture à une autre échelle. Qu’y a-t-il entre ces deux propositions ? Quel type d’espace ? Je peins des monochromes en pensant autant à <strong>De Chirico</strong> et à <strong>Bacon</strong> qu’à <strong>Malevitch</strong>.</div><div style='margin-bottom: 12px;'>L’importance réside dans la communication entre l’objet tableau et l’image. C’est pourquoi j’ai quitté le châssis pour peindre sur <strong>bois</strong>, permettant des arêtes plus nettes. Je laisse les tranches nues pour favoriser le jaillissement de la surface. Dernièrement, je m’attache à l’idée de <i>reflet</i> ou de <i>lumière</i>, venant troubler la nature du tableau, entre surface et profondeur.</div>",

        instagram: "https://www.instagram.com/hugo_ferretto/",
        images: [
            { src: "img/Hugo_Ferretto_1.jpg", caption: "" },
            { src: "img/Hugo_Ferretto_2.jpg", caption: "" },
            { src: "img/Hugo_Ferretto_3.jpg", caption: "" }
        ]
    },
    "Marta Budkiewicz": {
        text: "<div style='margin-bottom: 12px;'>Diplômée des <strong>Beaux-Arts de Paris</strong>, dans l'atelier de <strong>Giuseppe Penone</strong>, mon travail de plasticienne s'ancre souvent dans des souvenirs personnels. J'y explore les traces infimes, les bruits à la lisière du silence, afin d'interroger le rapport au temps et à la mémoire.</div><div style='margin-bottom: 12px;'>Issue d'une formation musicale approfondie en piano, j'intègre dans ma pratique des médiums variés tels que le dessin, la vidéo, le son et l'installation. J'y tisse des liens entre ces différentes approches et les façons d'appréhender ce qui est observé.</div><div style='margin-bottom: 12px;'>Mon travail cherche également à suspendre et à revenir vers ce qui a été, ce qui ne peut être saisi que par fragments dispersés : les perceptions sensibles, les souvenirs, ces instants fragiles et fugaces qui laissent des empreintes, faisant dialoguer réalité, mémoire et expérience vécue.</div>",
        website: "https://www.martabudkiewicz.com/",
        instagram: "https://www.instagram.com/marta.budkiewicz/",
        images: [
            { src: "img/Marta-Budkiewicz_dessin_serieminiscences.jpg", caption: "Dessin série Reminiscences, 100x73cm" },
            { src: "img/Marta-Budkiewicz_Oracles-predictions.JPG", caption: "Oracles et prédictions n°8, 2025, vue de l'exposition Nymphs just wannahave fun, Le Houloc 2025" },
            { src: "img/Marta-Budkiewicz_Pattern_dessinausol.avif", caption: "Pattern, dessin au sol, craie blanche, vue exposition Intervalles, Angle Art Contemporain, Saint-Paul Trois Châteaux" }
        ]
    },

    "Pauline Toyer": {
        text: "<div style='margin-bottom: 12px;'><strong>Pauline Toyer</strong>, née en 1987, vit et travaille à Blois (Cormeray) et Paris. Elle est diplômée de l'<strong>ENSA Bourges</strong> (2010) et a été résidente du post-diplôme de l'<strong>ENSBA Lyon</strong> (2014).</div><div style='margin-bottom: 12px;'>Elle a participé à plusieurs expositions personnelles et collectives, notamment aux <strong>Vestibule(s) de la Maison rouge</strong>, Fondation Antoine de Galbert, Paris (2014), à la +359 Gallery, Sofia (2019), au <strong>Creux de l'Enfer</strong>, Thiers (2020) et au <strong>Centre de création contemporaine Olivier Debré</strong> à Tours (2023).</div><div style='margin-bottom: 12px;'>Elle a été lauréate du programme de résidence de l'<strong>ADAGP</strong> à la <strong>Cité internationale des arts</strong> (2022).</div><div style='margin-bottom: 12px;'>Investie dans des projets collaboratifs, elle organise notamment avec <strong>Celsian Langlois</strong> l'évènement <i>Réunion Confort</i> à Cormeray (41). Ce projet est mené par l'association <strong>ateliers Canard</strong> qu'iels ont co-fondée en 2019 afin de soutenir la création artistique en milieu rural.</div>",
        website: "https://paulinetoyer.com/",
        instagram: "https://www.instagram.com/paulinetoyer/",
        images: [
            { src: "img/Pauline-Toyer_Fourrure.jpg", caption: "Fourrure #2" },
            { src: "img/Pauline-Toyer_GrandNez.jpg", caption: "Grand Nez" },
            { src: "img/Pauline-Toyer_CCCOD.jpg", caption: "CCCOD" },
            { src: "img/Pauline-Toyer_Bread-Dance.jpg", caption: "Bread Dance" },
            { src: "img/Pauline-Toyer_CCCOD-2.jpg", caption: "CCCOD 2" }
        ]
    },
    "Jules Dumoulin": {
   text: "<div style='margin-bottom: 12px;'>Diplômé de la <strong>Villa Arson</strong> en 2018, ma pratique se déploie dans le champ de la sculpture et de l'installation, particulièrement dans l'usage des techniques de <strong>moulage</strong>.</div><div style='margin-bottom: 12px;'>À la suite d'un grave accident de la route en 2015, j'ai ressenti le besoin, pour me ré-éduquer et pour me vider la tête, de marcher. J'ai arpenté de long en large la ville de Nice et toutes celles que je visitais. Lors de ces dérivées, mon attention s'arrêtait exclusivement sur des parties de véhicules cassés, des bribes déformées d'objets mécaniques. Ces objets me trouvaient, en quelque sorte. Ces fragments, je les ai accumulés, et, dans l'idée de les « rendre œuvre », je les ai soclés : je leur ai construit pour eux des supports de métal.</div><div style='margin-bottom: 12px;'>La <strong>Villa Arson</strong> terminée, j'ai rapporté à Paris uniquement la partie « objet trouvé » qui composait mes sculptures. J'ai commencé à les mouler puis à les reproduire en <strong>cire</strong> que je teignait de pigments et de pastels fondus.</div><div style='margin-bottom: 12px;'>La <strong>cire</strong> m'a laissée, d'une part, une forme de « droit à l'erreur » — je pouvais refondre ce qui ne me convenait pas, travailler ma technique de <strong>moulage</strong>, et l'affiner vers un geste plus simple centré sur la couleur, dans une démarche picturale. La <strong>sérialisation</strong> s'est établie comme un élément central de ma pratique. Je produis un minimum de formes nouvelles, je re-moule ainsi plutôt mes sculptures et j'en scanne certaines pour les imprimer en <strong>3D</strong> et jouer avec leur échelle, leurs matériaux.</div><div style='margin-bottom: 12px;'>Ainsi, mon travail s'est progressivement constitué autour des notions de <strong>sobriété</strong> et de <strong>réemploi</strong> empruntées à la pensée écologique, visant à tendre vers une remise en circulation perpétuelle des objets que je crée. Je trouve intéressant par ce protocole de fragiliser la valeur d'unicité de l'œuvre d'art ainsi que celle du geste artistique à l'heure où la notion de <strong>productivité</strong> est sérieusement remise en question.</div>",
   instagram: "https://www.instagram.com/julesdumoulin/",
        images: [
            { src: "img/Jules-Dumoulin_1.avif", caption: "" },
            { src: "img/Jules-Dumoulin_2.avif", caption: "" },
            { src: "img/Jules-Dumoulin_3.avif", caption: "" },
            { src: "img/Jules-Dumoulin_4.avif", caption: "" },
            { src: "img/Jules-Dumoulin_5.avif", caption: "" }
        ]
    },
    "Noemie Vincent Maudry": {
        text: "<div style='margin-bottom: 12px;'><strong>Noémie Vincent Maudry</strong>, artiste designeuse, née en 2001 en Bourgogne, est diplômée des <strong>Beaux-Arts du Mans</strong> en Design et Territoire en 2024 autour d'un travail sur des relations sensibles entre les êtres humains et leur environnement, notamment à travers l'attention portée aux plantes adventices, souvent réduites au statut de «mauvaises herbes».</div><div style='margin-bottom: 12px;'>Ces végétaux, présents dans les interstices des villes et les marges des paysages, deviennent des figures de résistance et des indicateurs d'écosystèmes discrets. Les notions d'espaces rudéraux, de friches et de tiers paysage que décrit dans son travail <strong>Gilles Clément</strong> permettent de penser ces lieux délaissés comme des réservoirs de biodiversité.</div><div style='margin-bottom: 12px;'>Ces réflexions prennent espace dans son travail à travers des sculptures, objets, photographies et installations, ainsi que des procédés expérimentaux comme l'anthotype.</div><div style='margin-bottom: 12px;'>Elle interroge notre regard sur le vivant et cherche à cultiver une attention renouvelée au monde qui nous entoure, en développant un dialogue poétique entre humains, matières et territoires.</div><div style='margin-bottom: 12px;'>Elle a exposé au <strong>Musée d'Art Moderne de Paris</strong> (<i>Les Flammes</i>, 2021), au <strong>Centre Céramique Contemporaine de La Borne</strong> (<i>Digital Soba</i>), à la <strong>Biennale Internationale de Design de Saint Étienne</strong> (<i>Le monde Sinon rien</i>, 2022), et récemment à Paris, au <strong>Wonder</strong> (<i>Summer Body</i>) et au <strong>Micro Centre d'Art de L'éprouvette</strong> (<i>Terra Strata</i>).</div>",
        instagram: "https://www.instagram.com/noemie.eon.vm/",
        images: [
            { src: "img/Noemie-Vincent-Maudry_1.avif", caption: "" },
            { src: "img/Noemie-Vincent-Maudry_2.avif", caption: "" },
            { src: "img/Noemie-Vincent-Maudry_3.avif", caption: "" }
        ]
    },
    "Anaïs Benguigui": {
        text: "<div style='margin-bottom: 12px;'><strong>Anaïs Benguigui</strong> est une artiste peintre basée à Paris. Diplômée des <strong>Beaux-Arts de Paris</strong> et formée en philosophie à la <strong>Sorbonne</strong>, elle développe une pratique picturale qui explore l'identité comme un processus de transformation continue, façonné par les relations, la mémoire et les héritages.</div><div style='margin-bottom: 12px;'>À partir de photographies issues de son environnement proche, elle réalise des peintures figuratives de grand format qui interrogent les moments de transition psychique et relationnelle.</div>",
         website: "https://www.anaisbenguigui.com",
        instagram: "https://www.instagram.com/anaisbenguigui/",
        images: [
            { src: "img/Anais-Benguigui_1.avif", caption: "" }
        ]
    },
    "Joerg Hurschler": {
      text: "<div style='margin-bottom: 12px;'><strong>Joerg Hurschler</strong> est un artiste visuel travaillant dans les nouveaux médias, mêlant cinéma, animation et esthétique du jeu vidéo pour explorer comment les systèmes de pouvoir façonnent l'espace, la perception, l'identité et la vie quotidienne.</div><div style='margin-bottom: 12px;'>Il est titulaire d'un Master of Arts en cinéma de la <strong>Haute École d'art et de design de Lucerne</strong> (Suis se) et de l'<strong>Université Hongik</strong> à Séoul, en Corée du Sud.</div>",
       website: "https://www.joerghurschler.com",
        instagram: "https://www.instagram.com/joergoninsta",
        images: [
            { src: "img/Joerg-Hurschler-1.jpg", caption: "" },
            { src: "img/Joerg-Hurschler_Schwarm.avif", caption: "Schwarm, 2023" },
{ src: "img/Joerg-Hurschler_State-Zero.avif", caption: "The aesthetics of state zero - Body 0.1, 2025" },
            { src: "img/Joerg-Hurschler-Deadworld-Protocol-still.avif", caption: "Deadworld Protocol, 2025" }, 
            { src: "img/Joerg-Hurschler-5.jpg", caption: "Entités numérique - Variante x0.01z, 2022" }
        ]
    },

    "Audrey Matt Aubert": {
        text: "<div style='margin-bottom: 12px;'>Ma pratique de la peinture s'attache à la présentation d'objets et de paysages magiques composés d'élements hétéroclytes (sphères, fruits, papillons, objets sculpturaux etc.) empruntés à divers corpus, depuis la peinture italienne du XVème siècle jusqu'aux sculptures modernes en passant par les illustrations d'encyclopédies du XVIIIème siècle.</div><div style='margin-bottom: 12px;'>Ce processus de citation s'élabore à partir de reproductions d'oeuvres glanées sur internet ou collectées sous forme de cartes postales mais aussi plus rarement à partir d'un travail d'observation d'objets existants. Les hybridations de sources iconographiques hétéroclites me permettent de créer des espaces magiques et d'engager une réflexion sur le rêve et les possibilités de la surface picturale.</div><div style='margin-bottom: 12px;'>Le plus souvent plongées sur fond de ciel nocturne ou d'une mer de sable, ces petites compositions deviennent les nouveaux protagonistes de mes peintures. En peignant les choses en portrait, je les investis d'une fonction narrative, dans chaque peinture les objets, textures, animaux ou végétaux sont présentés comme des personnages de théâtre. Ils sont des embrayeurs d'histoires qu'il reste à réveiller.</div>",
         website: "https://audreymattaubert.com/homepage/",
        instagram: "https://www.instagram.com/audrey.matt.aubert/",
        images: [
            { src: "img/Audrey-Matt-Aubert_1.avif", caption: "Galerie Isabelle Gounod, 2022" },
            { src: "img/Audrey-Matt-Aubert_2.avif", caption: "" },
            { src: "img/Audrey-Matt-Aubert_5.avif", caption: "Le grand paon, 2022, huile sur papier toilé, 56x47,6cm" },
       
            { src: "img/Audrey-Matt-Aubert_3.avif", caption: "Bleu Sahara III, 2022, huile sur papier toilé, 18,8x14cm" },
                 { src: "img/Audrey-Matt-Aubert_4.avif", caption: "Désirs du désert, 2022, huile sur toile, 170x136cm" },
            { src: "img/Audrey-Matt-Aubert_6.avif", caption: "Passiflore, 2022, huile sur toile, 120x86cm" }
        ]
    },

    "Mélissa Boucher": {
        text: "<div style='margin-bottom: 12px;'><strong>Mélissa Boucher</strong> est une artiste Franco-Bolivienne diplômée des <strong>Beaux-Arts de Paris</strong> qui développe ses projets en photographie, vidéo et dans des éditions d'artiste.</div><div style='margin-bottom: 12px;'>Le fil conducteur qui relie ses différents projets est un questionnement en miroir portant sur la part du réel et le statut de l'image.</div><div style='margin-bottom: 12px;'>À travers ses photographies, elle cherche à capturer les potentialités narratives de scènes, d'espaces, ou d'arrangements intérieurs. Elle s'intéresse en particulier aux à côté, à la présence d'objets ou de formes en apparence secondaires ouvrant un espace de jeu entre le récit documentaire et la fiction.</div>",
        website: "https://melissaboucher.fr/",
        instagram: "https://www.instagram.com/meliszaboucher/",
        images: [
            { src: "img/Melissa-Boucher_1.jpg", caption: "" },
            { src: "img/Melissa-Boucher_2.jpg", caption: "" },
            { src: "img/Melissa-Boucher_3.jpg", caption: "" }
        ]
    },

    "Agathe Dos Santos": {
      text: "<div style='margin-bottom: 12px;'>Diplômée des <strong>Beaux-Arts de Paris</strong> en 2019, j'axe ma recherche plastique autour de la survivance des images. Dernièrement j'ai réalisé une série de gravures sur bois décorées au feutre posca, où chaque tirage est l'occasion de repenser l'oeuvre, de changer la narration et les couleurs.</div><div style='margin-bottom: 12px;'>Les scènes que je représente sont issues de collages, où j'associe des figures de la peinture préraphaélite à celles de mannequins du défilé <i>Horn of Plenty</i> d'<strong>Alexander Mcqueen</strong>. Ces visages fardés aux couleurs pop et saturées, sont ceux de personnages ambigus et fluides.</div><div style='margin-bottom: 12px;'>La production de ces « femmes en série » me permet d'imaginer une multitude de personnages au travers desquels je projette certains de mes fantasmes. Reines, magiciennes, chimères, celles-ci deviennent des figures protectrices, comme des icônes ou des ex-votos.</div>",
       website: "https://agathedossantos.com",
        instagram: "https://www.instagram.com/dossantosagathe/",
        images: [
            { src: "img/Agate-Dos-Santos_Vase alchimique_2025.jpeg", caption: "Vase alchimique, 2025" },
            { src: "img/Agate-Dos-Santos_La-reine_2023.jpg", caption: "La reine, 2023" },
            { src: "img/Agate-Dos-Santos_Le Fluide_2023.jpeg", caption: "Le Fluide, 2023" },
            { src: "img/Agate-Dos-Santos_2025.jpeg", caption: "2025" }
        ]
    },

    "Mathilde Geldhof": {
        text: "<div style='margin-bottom: 12px;'>« Plutôt que d’explorer l’exotique, la photographe plasticienne investit l’endotique à la recherche d’une situation, d’une lumière ou d’une sensation produisant un décalage dans l’apparente familiarité des choses. Que ce soit par l’image seule, l’assemblage ou l’accrochage, elle confère au commun un pouvoir expressif proche du principe d’étrangéisation. À travers des gestes simples, mais précis, Mathilde Geldhof met en abyme notre regard et nous conduit à envisager la manière dont la réalité s’est aujourd’hui transformée en une vaste narration visuelle. Ses œuvres témoignent d’instants fugaces figés par l’acte photographique, relatant en creux son aspect mémoriel. Il ne s’agit pourtant pas de leur vouer une adoration, mais de les imaginer comme vecteurs d’un partage d’expériences et de mémoires. »</div><div style='margin-bottom: 12px; font-style: italic;'>— Extrait du texte Mathilde Geldhof, Investir l’infra-exordinaire de Thomas Fort</div><div style='margin-bottom: 12px;'><strong>Mathilde Geldhof</strong>, née en 1988 à Reims, diplômée des Beaux-Arts de Paris en 2014, vit et travaille en région parisienne. Son travail a reçu plusieurs prix (Bourse du Talent, Prix Impressions Photographiques des ateliers Vortex...) et le soutien de l’ADAGP et de la DRAC Île de France.</div><div style='margin-bottom: 12px;'>Ses oeuvres ont rejoint les collections du FMAC et du Fonds Estampe et Photographie de la BNF et ont été exposées dans différentes structures et institutions (BNF, Musée Guimet, Chartreuse de Villeneuve-Lès-Avignon, Maison des arts de Malakoff, Collection Lambert en Avignon...).</div><div style='margin-bottom: 12px;'>Elle a développé plusieurs projets dans le cadre de résidences en France et à l’étranger (Yishu 8 à Pékin, Friche La Belle de Mai à Marseille...) ainsi que dans plusieurs structures médicales dédiées au soin et à l’accompagnement de personnes en situation de handicap.</div><div style='margin-bottom: 12px;'><strong>Mathilde Geldhof</strong> a cofondé l’atelier collectif <strong>Le Houloc</strong> à Aubervilliers. Elle y a présenté l’exposition collective <i>S’habiter</i> en tant que commissaire en 2024.</div>", 
        website: "https://www.mathilde-geldhof.com/",
        instagram: "https://www.instagram.com/geldhofmathilde/",
        images: [
            { src: "img/Mathilde-Geldhof-4.jpg", caption: "La cheminée, 2022" },
            { src: "img/Mathilde-Geldhof-3.jpg", caption: "La maison de vacances, 2021" },
            { src: "img/Mathilde-Geldhof-2.jpg", caption: "Le mouchoir, 2024" },
            { src: "img/Mathilde-Geldhof-1.jpg", caption: "Gigogne, 2024" }
        ]
    },

    "Lise Stoufflet": {
        text: "<div style='margin-bottom: 12px;'>La peinture de <strong>Lise Stoufflet</strong> prend pour sujets des situations à cheval entre le réel et le fantastique. Cet entre-deux, qui est, précisément, l'apanage du conte, justifie une figuration narrative d'autant plus dérangeante et décalée que le traitement est simple et ancré dans un réel spatio-temporel par le biais d'une forme d'illustration.</div><div style='margin-bottom: 12px;'>Les traits sont nets, presque aseptisés, et les corps des personnages sont lisses comme ceux de pantins. Si bien que chaque élément est placé sous un signe générique – une femme, un homme, une main, un château, une maison, un lac – dans une douce schématisation qui laisse la scène ouverte à un possible réagencement.</div><div style='margin-bottom: 12px;'>Aucun détail superflu ne vient brouiller la lisibilité de l'œuvre et l'absence de caractérisation engendre une standardisation des figures, comme des emblèmes ou des poupées. Dans cette affirmation des formes, s'alimente l'étrangeté des compositions.</div><div style='margin-bottom: 12px; font-style: italic;'>C'est au sein même de la narration, offerte à la vue, que le bât blesse.</div><div style='margin-top: 12px; font-style: italic;'>— Elora Weill-Engerer</div>",
        website: "https://www.lisestoufflet.com/",
        instagram: "https://www.instagram.com/lisestoufflet/",
        images: [
            { src: "img/Lise-Stoufflet-2.jpg", caption: "" },
            { src: "img/Lise-Stoufflet-1.jpg", caption: "" },
            { src: "img/Lise-Stoufflet-3.jpg", caption: "" },
            { src: "img/Lise-Stoufflet-4.jpg", caption: "" }
        ]
    },

    "Mehdi Besnainou": {
        text: "<div style='margin-bottom: 12px;'><strong>Mehdi Besnainou Dounkas</strong> est un artiste français vivant à Paris. Il fait ses études à <strong>Olivier de Serres</strong> et aux <strong>Beaux-Arts de Paris</strong>.</div><div style='margin-bottom: 12px;'>Le travail de <strong>Mehdi Besnainou</strong> est pluridisciplinaire et questionne avec humour et sarcasme les rites, codes et tendances actuelles de sa génération et de ses contemporains.</div><div style='margin-bottom: 12px;'>Que ce soit dans ses pensées les plus introspectives ou dérisoires sur la condition humaine, ses troubles psychologiques, ses identités et dilemmes face à sa place dans une société en perpétuelle changement, son travail se caractérise par un jeu permanent entre langage oral, écrit et dessiné, répertoire journalier compulsif d'analogie sur les mouvements du monde, à la manière d'un polymathe à l'ère du numérique.</div><div style='margin-bottom: 12px;'>Partant du dessin et de l'écriture, sa pratique artistique s'étend à la peinture, la vidéo, la performance et la musique.</div><div style='margin-bottom: 12px;'>Le travail de <strong>Mehdi Besnainou</strong> a fait l'objet d'expositions de peinture, de performance, de concerts, de projection vidéo ou de carte blanche mêlant différents mediums dans des centres d'arts internationaux tels que le <strong>Palais de Tokyo</strong>, le <strong>Palais de Chaillot</strong> ou encore la <strong>Villette</strong>. Récemment son travail a été visible au <strong>19M</strong>, à la <strong>galerie Fille du Calvaire</strong> ou au <strong>musée de la chasse et de la nature</strong>.</div>",
        instagram: "https://www.instagram.com/mehdi_besnainou/",
        images: [
            { src: "img/Mehdi-Besnainou_1.avif", caption: "2024" },
            { src: "img/Mehdi-Besnainou_2.avif", caption: "Fièvre jaune, 2024" },
            { src: "img/Mehdi-Besnainou_3.avif", caption: "Four monkeys, 2023" },
            { src: "img/Mehdi-Besnainou_4.avif", caption: "19M, 2024" },
            { src: "img/Mehdi-Besnainou_5.avif", caption: "2024" },
            { src: "img/Mehdi-Besnainou_6.avif", caption: "Palais de Tokyo, 2024" }
        ]
    },

    "Laure Tiberghien": {
        text: "<div style='margin-bottom: 12px;'>Il n'est pas rare, à propos des photographies sans appareil de <strong>Laure Tiberghien</strong>, de faire référence aux peintures de <strong>Mark Rothko</strong> ou de <strong>Barnett Newman</strong>. Les œuvres de l'artiste, le plus souvent composées d'aplats colorés et de bandes ou lignes vibratoires, trouvent de fait des échos formels convaincants auprès de ces deux figures majeures de l'histoire de l'art américain.</div><div style='margin-bottom: 12px;'>Pour autant, il semble que son œuvre aurait à gagner à se défaire au moins temporairement de cette possible généalogie. D'abord parce que la question de l'abstraction n'est sans doute pas de celles qui comptent vraiment pour <strong>Laure Tiberghien</strong>. Sans pour autant vouloir renouer avec un quelconque désir de représentation, elle signale que les enjeux sont ailleurs.</div><div style='margin-bottom: 12px;'>L'artiste insiste sur les gestes qui président à ses images. Si elle évoque volontiers la dimension physique, voire chorégraphique du travail en laboratoire – « ce qui donne cet aspect vaporeux à l'image », explique-t-elle, « c'est le fait que je sois toujours en train de bouger » – elle souligne aussi l'incidence forte du type de support sur le rendu (sa brillance ou sa matité, son chatoiement), et la part de hasard inhérente au processus qu'elle aime guetter et amplifier.</div><div style='margin-bottom: 12px;'>Le papier photographique n'est pas seulement pour <strong>Laure Tiberghien</strong> le lieu où la lumière agit, mais aussi celui où se matérialise le contact de l'image avec le monde : l'air qui l'oxyde est aussi celui que nous respirons, et nous partageons cet invisible commun.</div><div style='margin-bottom: 12px;'>C'est aussi une logique ready-made qui guide <strong>Laure Tiberghien</strong> lorsqu'elle récupère d'anciens papiers citrates qu'elle laisse progressivement brunir à la lumière. Ces petits rectangles de feuille sensible, en apparence modestes, sont parmi ses pièces les plus directes et les plus explicites.</div><div style='margin-bottom: 12px;'>Ils tracent une autre voie que celle des références d'artistes peintres ou photographes, qui est celle du travail de la lumière, de sa traduction dans la matière photochimique soumise à l'écoulement du temps – notion considérée comme décisive par l'artiste. Les images de <strong>Laure Tiberghien</strong>, de ce point de vue, sont des matrices temporelles. Elles génèrent des zones colorées plus ou moins intenses résultant d'une certaine durée, des sortes de « couleurs-temps ».</div><div style='margin-bottom: 12px;'>Fruit du hasard mais aussi des collectes de l'artiste, matière changeante soumise à variations, résultat conjoint d'un support, d'un geste et d'une action lumineuse, ce que donne à voir l'œuvre n'est autre que la consistance même du temps.</div><div style='margin-top: 12px; font-style: italic;'>— Nathalie Delbard</div>",
        website: "https://www.lauretiberghien.com/",
        instagram: "https://www.instagram.com/lauretiberghien/",
        images: [
            { src: "img/Laure-Tiberghien_3.avif", caption: "Gradation #11" },
            { src: "img/Laure-Tiberghien_1.avif", caption: "499 #2" },
            { src: "img/Laure-Tiberghien_2.avif", caption: "Citrate" },
            { src: "img/Laure-Tiberghien_5.avif", caption: "MOONS" },
            { src: "img/Laure-Tiberghien_4.avif", caption: "Lithique #10" }
        ]
    },

    "Laura Rouzet": {
        text: "<div style='margin-bottom: 12px;'>Sous forme d'anticipation spéculative, <strong>Laura Rouzet</strong> tisse des univers aux frontières poreuses où les environnements humain, végétal, animal, minéral ou artificiel se confondent et se prolongent.</div><div style='margin-bottom: 12px;'>Explorant les vestiges du vivant et ses potentialités d'évolution, son travail plonge dans les zones troubles de la nature et de ses psychés. À l'intersection de la sculpture, de l'installation, et de la danse, sa pratique est marquée par l'expérience du corps, qu'elle perçoit comme un tissu connectif qui nous lie à l'autre.</div><div style='margin-bottom: 12px;'>De la prise d'empreinte au mouvement, le corps et la matière – argile, sève naturelle, grès – s'émancipent dans des espaces liminaires pour devenir autre.</div><div style='margin-bottom: 12px;'>En cette ère d'anxiété environnementale, <strong>Laura Rouzet</strong> interroge la perméabilité des statuts humains et non-humains en imaginant de nouvelles formes d'équilibre dans un futur alternatif, possible ou rêvé.</div>",
        website: "https://www.laurarouzet.com/",
        instagram: "https://www.instagram.com/laurarouzet/",
        images: [
            { src: "img/Laura_Rouzet_1.jpg", caption: "" },
            { src: "img/Laura_Rouzet_2.jpg", caption: "" },
            { src: "img/Laura_Rouzet_3.jpg", caption: "" },
            { src: "img/Laura_Rouzet_4.jpg", caption: "" },
            { src: "img/Laura_Rouzet_5.jpg", caption: "" },
            { src: "img/Laura_Rouzet_6.jpg", caption: "" }
        ]
    },

    "Mathieu Roquigny": {
        text: "<div style='margin-bottom: 12px;'><strong>Mathieu Roquigny</strong> entreprend une démarche où hasard, quotidien et humour entrent en interaction. Le jeu, le détournement d'objets mais surtout l'instinct de collectionneur sont des constantes de son travail qui se construit à travers l'ordinaire.</div><div style='margin-bottom: 12px;'>L'usage d'un vocabulaire formel minimal et de matériaux modestes confère à ses œuvres une apparente simplicité qui ne fait que renforcer leur redoutable efficacité. Mathieu pénètre en effet un champ performatif où tout ce qui l'entoure peut être soumis à une seconde lecture, à une tout autre interprétation, intensément plus profonde et essentielle.</div><div style='margin-bottom: 12px;'>Cette impression de créer tout en passant le temps, en s'arrêtant sur des fragments de l'éphémère et du banal, tout en révélant leur pouvoir vital, dégage une insatiable sensation de fragilité et, étrangement, d'attirante et de joyeuse beauté.</div><div style='margin-bottom: 12px; font-style: italic;'>C'est cette polysémie qui donne toute sa richesse et son originalité à l'œuvre de Mathieu Roquigny.</div><div style='margin-top: 12px; font-style: italic;'>— Pauline Guelaud</div>",
        website: "http://www.mathieuroquigny.com/",
        instagram: "https://www.instagram.com/mathieuroquigny/",
        images: [
            { src: "img/Mathieu-Roquigny_1.jpg", caption: "" },
            { src: "img/Mathieu-Roquigny_2.jpg", caption: "" },
            { src: "img/Mathieu-Roquigny_3.jpg", caption: "" },
            { src: "img/Mathieu-Roquigny_4.jpg", caption: "" },
            { src: "img/Mathieu-Roquigny_5.jpg", caption: "" }
        ]
    },

    "Lenny Rébéré": {
        text: "<div style='margin-bottom: 12px;'>« C'est un rituel auquel <strong>Lenny Rébéré</strong> s'astreint quotidiennement en rentrant de son atelier : il cherche, sélectionne et archive les images qui lui arrivent au gré de ses requêtes, parmi les quelques deux cent millions de clichés publiés chaque jour sur Internet. Ces images décontextualisées, désirées par l'artiste pour les formes qui les composent, viennent ponctuer ses œuvres, s'emmêlant les unes aux autres pour former des paysages brumeux.</div><div style='margin-bottom: 12px;'>Comme lorsqu'on avance au bord d'un chemin sur lequel une lourde fumée s'est s'évanouie, c'est donc en tâtonnant que l'on découvre le travail de <strong>Lenny Rébéré</strong>. Même son évolution chromatique qui semblerait a priori réchauffer ses peintures (l'artiste passant du noir et blanc, au rouge) les maintient plongées dans une atmosphère toujours plus énigmatique, propre aux déambulations nocturnes.</div><div style='margin-bottom: 12px;'>C'est la couleur que les lampadaires de nos villes étalent chaque nuit sur nos chaussées, elle est la chaude lumière qui voile les balades baudelairiennes. Un rouge qui agit aussi en contraste entre une photographie que l'on viendrait révéler, embaumée de l'éclairage sanguin des chambres noires, et une image sans doute jamais couchée sur papier, aujourd'hui égarée dans les abîmes du numérique. »</div><div style='margin-top: 12px; font-style: italic;'>— Extrait du texte <i>Au-delà du visible</i> par Camille Bardin pour l'exposition <i>Infras</i>, 2019, Galerie Isabelle Gounod, Paris.</div>",
        website: "https://www.lennyrebere.com/",
        instagram: "https://www.instagram.com/lennyrebere/",
        images: [
            { src: "img/Lenny-Rebere_1.jpg", caption: "" },
            { src: "img/Lenny-Rebere_2.jpg", caption: "" },
            { src: "img/Lenny-Rebere_3.jpg", caption: "" },
            { src: "img/Lenny-Rebere_4.jpg", caption: "" },
            { src: "img/Lenny-Rebere_5.jpg", caption: "" }
        ]
    },

    "Charlotte Heninger": {
      text: "<div style='margin-bottom: 12px;'><strong>Charlotte Heninger</strong> met en scène de nouvelles potentialités d’interaction entre les espèces passées, présentes et futures dans des paysages fictifs comme des cartes postales d’un monde qui n’existe pas encore. Son travail propose une vision sur nos intériorités, les espèces, les genres : un animisme futuriste.</div><div style='margin-bottom: 12px;'>Les dispositifs d’installation de l’artiste font écho aux strates de mémoire qui se sédimentent — dans le cerveau et dans les sols. Cette démarche lui permet d’explorer la manière dont les symboles se transmettent sans forcément se perpétuer par la parole ou l’écrit. Nos salives, leurs sèves, incarnent l’apparition et l’épuisement des organismes.</div><div style='margin-bottom: 12px;'>Quelles sont les limites de nos règnes ? Sommes-nous immortel·le·s, en perpétuelle réactivation ? Des fluides nous maintiennent en vie – car c’est justement bien de vivant dont il s’agit ici. Des cycles qui nous dépassent entrent en résonance, les jaillissements et les disparitions sont fluctuant·e·s.</div>",
       website: "",
        instagram: "https://www.instagram.com/charlotteheninger/",
        images: [
            { src: "img/Charlotte-Heninger-1.jpg", caption: "" },
            { src: "img/Charlotte-Heninger-2.jpg", caption: "" },
            { src: "img/Charlotte-Heninger-3.jpg", caption: "" },
            { src: "img/Charlotte-Heninger-4.jpg", caption: "" },
            { src: "img/Charlotte-Heninger-5.jpg", caption: "" },
            { src: "img/Charlotte-Heninger-6.jpg", caption: "" }
        ]
    },

    "Clémence Mauger": {
      text: "<div style='margin-bottom: 12px;'>L’indétermination plane à tous les niveaux dans le travail pictural de <strong>Clémence Mauger</strong>, et dans le choix des motifs d’abord qui peuvent autant évoquer l’infiniment grand que l’infiniment petit.</div><div style='margin-bottom: 12px;'>Il est notamment nourri d’une imagerie de pointe qui reproduit des éléments imperceptibles à l’oeil nu - comme celles du télescope Hubble ou des microscopes à ondes électriques. Ces images, créées dans le cadre de la recherche scientifique, sont le résultat de la traduction d’informations, souvent non photographiques. En jouant d’ambiguité avec des évocations de cette imagerie scientifique «implacable », le doute plane sur l’origine de ces formes et leur processus de fabrication.</div><div style='margin-bottom: 12px;'>A l’origine, il y a l’intérêt pour les végétaux croisés au quotidien. La contemplation des plantes la nuit, placées sous les lumières artificielles de la ville, a amené Clémence Mauger à photographier et s’inspirer d’une végétation hallucinée, semblant jaillir du béton comme des sortes d’apparitions. La fascination pour la rareté de ces êtres vivants en milieu urbain l’a orientée dans une réflexion à l’opposé d’une nature brute ou sauvage.</div><div style='margin-bottom: 12px;'>Ainsi, elle mixe des motifs de végétaux en plan resserré avec des couleurs acidulées, ou en noir et blanc, et avec un traitement pictural vaporeux. La fine couche de pigments déposée est mise en lumière par le fond du tableau, lisse et lumineux grâce à la préparation à la poudre de marbre. La liquidité et la légèreté de la peinture ainsi que l’absorption minérale du support parlent intrinsèquement de porosité et d’interconnexions environnementales.</div><div style='margin-bottom: 12px;'>Dans les grands écarts d’échelle des références convoquées, la tentation est d’établir des points de comparaison avec des choses connues, mais Clémence Mauger entends pourtant maintenir le doute. Les images fluos des nébuleuses stellaires ou celles acidulées des lames de verre de laboratoire ouvrent un champ de rencontres infinies, aussi mystérieux dans leur confection que dans leur représentation.</div><div style='margin-bottom: 4px; text-decoration: underline; font-weight: bold;'>Biographie :</div><div style='margin-bottom: 12px;'><strong>Clémence Mauger</strong> est née en 1991 à Roubaix. Après un master d’arts plastiques à Paris 1 et un DNSEP à la <strong>Villa Arson</strong> à Nice, elle a été sélectionnée pour le <strong>prix Emerige</strong> en 2020. Elle a présenté deux expositions personnelles au centre d’art <strong>Les églises</strong> à Chelles et à <strong>La Serre</strong> à Saint-Etienne. Trois de ses peintures ont été acquises par le <strong>Frac Auvergne</strong> et deux d’entre elles ont été exposées lors de l’exposition <i>Beautés</i> au FRAC en 2023. Son travail a été aussi présenté au <strong>musée de l’Orangerie</strong> en 2025 lors de l’exposition « Dans le flou, une autre vision de l’art de 1945 à nos jours », qui a ensuite migré au <strong>CaixaForum</strong> à Madrid (« Desen focado, otra visión del arte ») et finalement au <strong>CaixaForum</strong> de Barcelone (printemps 2026).</div><div style='margin-bottom: 12px;'>Clémence Mauger aime adapter sa pratique aux espaces offerts, en créant de grands formats sur mesure ou in situ, comme à Saint-Etienne pour <strong>Le Mur</strong> (2025) et dans le Morbihan pour <strong>L’art dans les chapelles</strong> (été 2026).</div>",
       website: "",
        instagram: "https://www.instagram.com/clemencemau/",
        images: [
            { src: "img/Clemence-Mauger-2.jpg", caption: "Moon pods (1) & (2), 2022" },
            { src: "img/Clemence-Mauger-3.jpg", caption: "Hubble bubble, 2021" },
            { src: "img/Clemence-Mauger-1.jpg", caption: "Space Flower, 2023" },
            { src: "img/Clemence-Mauger-4.jpg", caption: "Rainy Milky Way (détail), 2020" }
        ]
    },

    "Mikaël Monchicourt": {
        text: "<div style='margin-bottom: 12px;'>Le travail de l'artiste <strong>Mikaël Monchicourt</strong> est fait de détours, de tâtonnements, de questionnements dont l'issue est à rechercher dans un recoin labyrinthique de l'esprit. La pratique ondoie, tout comme les idées chez l'artiste qui procède par assemblage, accumulation, distorsion et effacement combinant des éléments hétérogènes (peinture, encre, impression, colle blanche, aluminium, rhodoïd, tissu, couverture de survie) donnant corps à une image concentrée, où le chaos devient équilibre formel.</div><div style='margin-bottom: 12px;'><strong>Mikaël Monchicourt</strong> décortique, brise, tisse à l'infini des liens entre les images, les mots, leurs sons, leur forme pour les faire basculer d'un état de symbole à celui de matière, physique et palpable, soumise à la loi de la gravité et aux flux.</div><div style='margin-bottom: 12px;'>Les images et les médiums s'entremêlent, se recouvrent pour finalement être piégés dans la résine. L'épaisseur devient plane, compressée, ne laissant que le souvenir de son histoire et de ses aspérités. On voit sans voir, on imagine plutôt, tel un archéologue qui recrée ce qui a pu se jouer sur son lieu de fouille.</div><div style='margin-bottom: 12px;'>Les œuvres de l'artiste sont autant le résultat d'une pratique minutieuse, maîtrisée et consciente que d'une recherche empirique faite de rencontres hasardeuses sur Google Image, de concours de circonstances et d'expérimentations. Il s'interroge sur les circonstances d'existence d'une image, sa mise à distance tout en la précipitant sous une résine qui se voudrait inaltérable.</div><div style='margin-bottom: 12px;'><strong>L'artiste</strong> suit ainsi la route sinueuse de ses obsessions se transformant en collectionneur de statistiques (<i>Le bureau du statisticien</i>, 2014 ; série <i>Stats</i>, 2021) de lettres (<i>Collection de lettres</i>, 2018), de formes, n'hésitant pas à réemployer les images de ses œuvres qu'il dissèque pour leur donner une autonomie et les faire entrer dans un nouvel inventaire (série <i>Sans titre</i>, 2021).</div><div style='margin-top: 12px; font-style: italic;'>— Myriam Boutry, juin 2021</div>",
        website: "https://www.mikael-monchicourt.com",
        instagram: "https://www.instagram.com/mikaelmonchicourt/",
        images: [
            { src: "img/Mikaël Monchicourt.avif", caption: "" },
            { src: "img/Mikaël Monchicourt_2.avif", caption: "" },
            { src: "img/Mikaël Monchicourt_3.avif", caption: "" },
            { src: "img/Mikaël Monchicourt_4.avif", caption: "" },
            { src: "img/Mikaël Monchicourt_5.avif", caption: "" }
        ]
    },

    "Eloïse Le Gallo": {
      text: "<div style='margin-bottom: 12px;'>Diplômée des <strong>Beaux-Arts de Paris</strong> en 2013, <strong>Eloïse Le Gallo</strong> travaille en duo avec <strong>Julia Borderie</strong> depuis 2016. Artistes-réalisatrices nées en 1989, elles font de l'expérience de l'altérité une condition de la création artistique. Sur un mode exploratoire, elles s'intéressent à l'interaction profonde que l'eau entretient avec les territoires, de la source à l'océan.</div><div style='margin-bottom: 12px;'>Dans une approche documentaire poétique, l'œil de la caméra opère en catalyseur de rencontre, tout en questionnant les gestes humains qui façonnent matières et territoires. Au cœur d'un maillage de disciplines (artisanat, géologie, chimie, biologie marine), leur travail se développe à la croisée de la sculpture et du cinéma.</div><div style='margin-bottom: 12px;'>Elles sont diplômées du <strong>Fresnoy - Studio national des arts contemporains</strong> en duo en 2023. Récemment, leur recherche porte sur les complémentarités entre forme savante et forme sensible via des collaborations avec des scientifiques.</div><div style='margin-bottom: 4px; text-decoration: underline; font-weight: bold;'>Recherche et publications :</div><div style='margin-bottom: 12px;'>En parallèle, <strong>Eloïse Le Gallo</strong> développe depuis 2012 une recherche sur l'artiste <strong>HC Westermann</strong>. Elle a publié les articles <i>Horace Clifford Westermann, une mécanique de l'idée</i> dans <strong>ArtPress</strong> (février 2019) et <i>Horace Clifford Westermann : si l'homme était une idée !</i> dans les <strong>Cahiers du Musée National d'Art Moderne</strong> (Hiver 2019/2020).</div>",
       website: "http://www.eloiselegallo.com/index.html",
        instagram: "https://www.instagram.com/borderielegallo/",
        images: [
            { src: "img/Eloise-Le-Gallo_Julia Borderie_Remontage_Lithostase et Tachychronie_2024_©FredMargueron.jpeg", caption: "Remontage : Lithostase et Tachychronie, Eloïse Le Gallo & Julia Borderie, 2024, films 16 mm numérisés, 11'55 et 9'" },
            { src: "img/Eloise-Le-Gallo_Julia Borderie_Æquo_2023.jpeg", caption: "ÆQUO, Eloïse Le Gallo & Julia Borderie, 2023, film 16 mm et 3D, 20'" },
            { src: "img/Eloise-Le-Gallo_Julia Borderie_Bleu_silico_2022.jpeg", caption: "Bleu Silico, Eloïse Le Gallo & Julia Borderie, 2022, film 16 mm et HD 16'" },
            { src: "img/Eloise-Le-Gallo_Julia Borderie_Troisieme_main_2021_©Nicolas Brasseur.jpeg", caption: "La troisième main, Eloïse Le Gallo & Julia Borderie, 2021, Verre, métal, plâtre, 120 x 30 x 40 cm" },
            { src: "img/Eloise-Le-Gallo_Julia Borderie_yec_silex_2021_©RachaelWoodson.jpeg", caption: "Yec silex, 2021, Silex, 22,5 x 28 x 7 cm" }
        ]
    },

    "Lucie Douriaud": {
        text: "<div style='margin-bottom: 12px;'>« Ne rien extraire ni prélever, faire avec l'existant : telle serait la devise de <strong>Lucie Douriaud</strong>, dont l'économie de production observe une éthique de la sobriété reposant sur la récupération des chutes et déchets, leur pulverisation et réemploi. »</div><div style='margin-bottom: 12px;'>« L'extractivisme sans borne qui ravage les écosystèmes, la production accélérée et massive des déchets débordent donc les préoccupations des années 1970. Habituée dès la primaire à faire des nettoyages de printemps en forêt, l'artiste appartient à cette génération saisie par l'éco-anxiété et la solastalgie, ce sentiment d'impuissante tristesse face à la disparition d'un paysage ou d'une saison.</div><div style='margin-bottom: 12px;'>Témoin de la fuite de carburants dans les océans et de plastiques dans les organismes, <strong>Douriaud</strong> pense certaines sculptures comme de véritables pièges, capables d'incorporer des particules de matière dans la course effrénée qui les propulse de la mine à la décharge, de leur site d'extraction à celui de leur enfouissement. »</div><div style='margin-top: 12px; font-style: italic;'>— Hélène Meisel, Collecter, trier, pulveriser, piéger. La méthode Douriaud, bourse Ekphrasis ADAGP, novembre 2024</div>",
        website: "https://luciedouriaud.fr/",
        instagram: "https://www.instagram.com/lucie.douriaud/",
        images: [
            { src: "img/Lucie-Douriaud_Quand un océan meurt_2021.jpg", caption: "Quand un océan meurt, une montagne naît, 2021, moulage, plâtre, plastiques et coquillages broyés, bois brûlé, acier, 150 x 240 x 300 cm, © Salim Santa Lucia" },
            { src: "img/Lucie-Douriaud-The next oil_2_2023.jpg", caption: "The next oil #2, 2023, moulage, pâte de verre, acier, laiton, cuivre, installation aux dimensions variables, © Salim Santa Lucia" },
            { src: "img/Lucie-Douriaud-The next oil_2b_2023.jpg", caption: "The next oil #2, 2023, © Salim Santa Lucia" },
            { src: "img/Lucie-Douriaud_Abies Nordmanniana_2024.jpg", caption: "Abies Nordmanniana #2, 2024, aiguilles d'un sapin de Noël broyées, tubes PVC cristal, fils métalliques, tourillons brûlés, © Salim Santa Lucia" },
            { src: "img/Lucie-Douriaud_Nouer le Dur_2024.jpg", caption: "Nouer le Dur, 2024, feutre et encre sur papier Bristol, tressage aux fils métalliques, bois brûlé, © Mathieu Roquigny" }
        ]
    },

    "Célia Coëtte": {
     text: "<div style='margin-bottom: 12px;'><strong>Célia Coëtte</strong>, née en 1988 en région parisienne, est artiste plasticienne, diplômée des <strong>Beaux-Arts de Paris</strong> en 2016 avec les félicitations du jury. Dans une pratique pluridisciplinaire, tournée principalement vers la sculpture-installation et la performance, son travail évoque des rituels vernaculaires tels que la danse, la fête et le carnaval, tout en abordant en creux la surconsommation et l'épuisement des corps.</div><div style='margin-bottom: 12px;'>Elle a participé au <strong>63ème salon de Montrouge</strong> (2018) et a exposé dans des institutions comme la <strong>Maison des arts de Malakoff</strong> ou le <strong>Parc Saint Léger</strong>, ainsi que dans les galeries <strong>Laure Roynette</strong>, <strong>Isabelle Gounod</strong>, <strong>PCP</strong> ou <strong>Michel Journiac</strong>.</div><div style='margin-bottom: 12px;'>Elle a effectué des résidences à la <strong>Maison Artagon</strong> (2023), à la <strong>Fondation Fiminco</strong> (2025) et au <strong>centre Tignous</strong> (2026). Elle expose également au sein d'artist-run-spaces tels que <strong>DOC!</strong>, <strong>Zone Sensible</strong> ou <strong>le Houloc</strong>, et collabore avec des collectifs comme <strong>Ygrève</strong> ou <strong>Thundercage</strong>.</div><div style='margin-bottom: 12px;'>Depuis 2023, elle écrit et interprète des performances où elle explore les sujets de l'altérité, de l'empathie et du dépassement de soi, enrichies par sa formation en danse contemporaine.</div>",
     website: "https://celiacoette.com/",
        instagram: "https://www.instagram.com/celiacolette/",
        images: [
            { src: "img/Celia-Coette_Les Parques-2022.JPG", caption: "Les Parques, 2022, installation murale, Thundercage - © Romain Vicari" },
            { src: "img/Celia-Coette_Dévoration-2022.jpg", caption: "Dévoration, 2022, Performance avec biscuits de céramique - performance, 47 Résidence" },
            { src: "img/Celia-Coette_Our-Remaining-body-rate-2025.jpg", caption: "Our Remaining body rate, 2025, Installation, Fondation Fiminco, © Manuel Abella" },
            { src: "img/Celia-Coette_Ce-que-nos-corps-ont-en-commun.jpg", caption: "Ce que nos corps ont en commun (Une nuit sur ton épaule), Céramique, © Célia Coëtte" },
            { src: "img/Celia-Coette_Le-Vestiaire_2025.jpg", caption: "Le Vestiaire, 2025, Fondation Fiminco © Célia Coëtte" }
        ]
    },

    "Adalbert Khan": {
        text: "",
        website: "https://www.adalbertkhan.fr/",
        instagram: "https://www.instagram.com/adalbertkhan_vojta/",
        images: [
            { src: "img/Adalbert-Khan_1.jpg", caption: "Nous sommes tous innocents, Kirghizistan 2016 - 2020" },
            { src: "img/Adalbert-Khan_2.jpg", caption: "Le Grand Ouzbek, Ouzbékistan 2016 - 2020" },
            { src: "img/Adalbert-Khan_3.jpg", caption: "Les lendemains, Kazakhstan 2016 - 2020" },
            { src: "img/Adalbert-Khan_4.jpg", caption: "Le jour viendra du Louvre Issyk Kul, Kirghizistan 2016 - 2020" }
        ]
    },

    "Raphaël Tiberghien": {
        text: "<div style='margin-bottom: 12px;'>Je m'intéresse aux rapports qu'entretiennent les formes plastiques avec le langage. Au moment où le sens quitte nos représentations mentales pour s'inscrire dans la matière. À celui où un élément de la réalité physique devient significatif à nos yeux. Les mots, comme les objets, sont les supports d'échanges de sens et de valeurs.</div><div style='margin-bottom: 12px;'>Partant d'une pratique de l'écriture, j'utilise l'espace de l'exposition pour déployer cette dernière, la prolonger, l'amplifier, et tenter ainsi de dégager d'autres manières de dire ou de percevoir. À chaque fois, il s'agit de chercher le seuil, le point de bascule entre le fond et la forme. De saisir les dialogues entre le conceptuel et le sensible, la pensée et le corps, l'individuel et le collectif... dans l'atelier, ces notions trouvent leur pendant dans des jeux de transparence et d'opacité, de mollesse, de densité, etc.</div><div style='margin-bottom: 12px;'>J'aime à envisager l'art comme une pratique expérimentale au sein de laquelle des formes hétérogènes participent ensemble de la cohérence d'une recherche. Le son est l'un des éléments du vocabulaire que je développe. Je m'intéresse à sa capacité à occuper un volume, à restituer la temporalité de la parole par l'intermédiaire de la voix. La céramique en est un autre, dont la sensualité peut faire penser à la chair.</div><div style='margin-bottom: 12px;'>J'utilise le métal, le plâtre, le bois, médiums traditionnels de la sculpture, mais aussi des techniques hybrides, mêlant éditions papier ou installations numériques par exemple.</div><div>Ces techniques sont pour moi autant d'outils, avec lesquels je compose comme on assemblerait des signes sur une feuille de papier. L'exploration des porosités entre les catégories de l'expérience artistique vise à faire émerger d'entre les formes et les significations un espace d'observation ouvert sur des réalités humaines ; j'ai le sentiment d'avoir atteint mon objectif quand une pièce fonctionne comme un révélateur.</div>",
        website: "https://raphaeltiberghien.com/",
        instagram: "https://www.instagram.com/raphaeltiberghien/",
        images: [
            { src: "img/Raphael-Tiberghien_pensee_qui_reste_1.jpg", caption: "Une Pensée qui reste, 2022" },
            { src: "img/Raphael-Tiberghien_soulevement_des_objets.jpg", caption: "Le soulèvement des objets, 2013" },
            { src: "img/Raphael-Tiberghien_secretions_1.jpg", caption: "Sécrétions, 2018" },
            { src: "img/Raphael-Tiberghien_secretions_scenes_1.jpg", caption: "Sécrétions – série des scènes, 2019" },
            { src: "img/Raphael-Tiberghien_Velato.jpg", caption: "Velato, 2016" }
        ]
    },

    "Mercedes Semino": {
        text: "<div style='margin-bottom: 12px;'>Architecte de l'illusion, <strong>Mercedes Semino</strong> troque les motifs naturels pour des ruines contemporaines aux couleurs prémodernes. Dans ce décor surréaliste, inutile de chercher une perspective logique. L'artiste s'amuse à nous perdre dans un labyrinthe d'escaliers sans arrivée pour mieux nous interroger sur l'appropriation humaine de l'espace, à l'épreuve du temps.</div><div style='margin-bottom: 12px;'>La texture granuleuse de ses toiles architecturales convoquerait une ancienne fresque de <strong>Giotto</strong> sortie de l'oubli.</div><div style='margin-bottom: 12px;'>Diplômée des <strong>Beaux-Arts de Paris</strong> en 2018, <strong>Mercedes</strong> prolonge l'aspect granuleux dans ses céramiques design, contrastant avec la rigidité des lignes qui les ornent.<br><br>Voilà de quoi contrarier les angles droits qui n'existent aussi parfaitement que dans les sociétés industrialisées.</div>",
        website: "",
        instagram: "https://www.instagram.com/mercedes_semino/",
        images: [
            { src: "img/Mercedes-Semino_Catastrophe_2024.PNG", caption: "Catastrophe, 2024" },
            { src: "img/Mercedes-Semino_2022.PNG", caption: "" },
            { src: "img/Mercedes-Semino_2_2022.PNG", caption: "" },
            { src: "img/Mercedes-Semino_3_2022.PNG", caption: "" },
            { src: "img/Mercedes-Semino_Huile sur bâche de protection noire_2022.PNG", caption: "Huile sur bâche de protection noire, 2022" }
        ]
    },

    "Vanina Langer": {
        text: "<div style='margin-bottom: 12px;'>Mon travail questionne notre relation à l'infini, du vivant et de l'espace. Son inconcevabilité pour notre esprit qui pense en termes de contenu/contenant, me fascine. Dans l'histoire de l'art, j'ai toujours été interpellée par la relation des figures au fond, arrière-plan mais aussi sens de l'œuvre, qui lorsqu'il s'agit d'un chef d'œuvre, fuit toujours ailleurs, laissant le spectateur dans un cheminement éternel.</div><div style='margin-bottom: 12px;'>Les sujets qui travaillent mes œuvres sont la femme, la nature et la culture du sens et d'une spiritualité dans la création d'images et de mythologies. Le motif du lien – ligne de fuite tout comme liane lancée dans sa course à la lumière, est un fil conducteur plastique et théorique.</div><div style='margin-bottom: 12px;'>Qu'il s'agisse de dessins ou d'installations, d'œuvres monumentales ou de microcosmes miniatures, je pars toujours d'une chute, d'un fragment ; tout se meut ensuite comme une plante. Je dessine, recouvre, coupe et pare jusqu'à une forme de cuisson. Les motifs se reproduisent pour être recouverts, retaillés, recousus, ré-parés… jusqu'à ce que le fond et la forme semblent rester en suspens.</div><div>J'accumule références et motifs par analogies jusqu'à une forme d'éclatement polysémique. Son mystère s'exprime souvent dans des œuvres totales proposant au spectateur une expérience polysensorielle. Les mythologies que je compose sur quelques années tendent de plus en plus vers une forme de fête.</div>",
        website: "https://www.vaninalanger.com",
        instagram: "https://www.instagram.com/vanina.langer/",
        images: [
            { src: "img/Vanina-Langer_Le-Paysage-de-la-Loba.jpg", caption: "Le Paysage de la Loba" },
            { src: "img/Vanina-Langer_Faire-lautruche-Cleopatre.jpg", caption: "Faire l'autruche - Cléopâtre" },
            { src: "img/Vanina-Langer_Faire-lautruche-Menines.jpg", caption: "Faire l'autruche - Ménines" },
            { src: "img/Vanina-Langer_Gloria-Performance.jpg", caption: "Gloria - Performance" },
            { src: "img/Vanina-Langer_Portrait-Cleo-Marguerite.jpg", caption: "Portrait Cléo Marguerite" }
        ]
    },

    "Elisa Chaveneau": {
       text: "<div style='margin-bottom: 12px;'><strong>Elisa Chaveneau</strong> est née en 2000 à Châtellerault. Elle vit et travaille à Paris. Artiste plasticienne, elle est diplômée du DNSEP MAGMA (Art & Géomatériaux) aux <strong>Beaux-Arts du Mans</strong> et d'un master en Recherche et Création - Écologie des arts et des médias à l'<strong>Université Paris-Vincennes</strong>.</div><div style='margin-bottom: 12px;'>Elle développe dans sa pratique artistique une cohabitation sensible autour des relations inter-espèces, entre les humains et les non-humains. Elle interroge nos relations et notre capacité à coexister avec les vivants autres qu'humains à travers des sculptures et des installations, mais aussi par le dessin ou le son.</div><div style='margin-bottom: 12px;'>Ses recherches se fondent sur l'idée d'une crise de la sensibilité, c'est-à-dire une perte de lien avec les formes de vies autres qu'humaines, invisibles, rendues muettes par nos systèmes productivistes.</div><div style='margin-bottom: 12px;'>Elle a exposé au <strong>Musée d'Art Moderne de Paris</strong> (<i>Les Flammes</i>, 2021), au <strong>Centre Céramique Contemporaine de La Borne</strong> (<i>Digital Soba</i>), à la <strong>Biennale Internationale Design de Saint-Étienne</strong> (<i>Le monde Sinon rien</i>, 2022) et au <strong>Jardinier de Montrouge</strong> en 2025.</div><div style='margin-bottom: 12px;'>Récemment, elle a exposé à Paris au <strong>Wonder</strong> (<i>Summer Body</i>) et au <strong>Micro Centre d'Art de L'éprouvette</strong> (<i>Terra Strata</i>), aux côtés de <strong>Noémie Vincent-Maudry</strong> avec qui elle a co-fondé le studio <strong>Nom'É</strong> en 2025.</div>",
        instagram: "https://www.instagram.com/elisachaveneau/",
        images: [
            { src: "img/Elisa-Chaveneau_1.avif", caption: "" },
            { src: "img/Elisa-Chaveneau_2.avif", caption: "" },
            { src: "img/Elisa-Chaveneau_3.avif", caption: "" },
            { src: "img/Elisa-Chaveneau_4.avif", caption: "" }
        ]
    },

    "Kevin Rouillard": {
        text: "<div style='margin-bottom: 12px;'><strong>Kevin Rouillard</strong> crée des installations et des sculptures murales à partir de bidons qu'il aplatit en les martelant, ou de plaques en métal soudées ensemble. Imposantes et austères, ses pièces s'appuient sur la logique du recyclage : il récupère des matériaux destinés à être transformés – bidons, plaques métalliques – pour les classer, les organiser, les soumettre à un procédé qui les amenuise et les soustrait à la circulation des biens.</div><div style='margin-bottom: 12px;'>Ce geste de soustraction nous invite à une pause dans la logique de consommation.</div><div style='margin-bottom: 12px;'>Son choix de matériaux se fait sans hiérarchie : aucune pièce n'est privilégiée par rapport à une autre, toutes deviennent égales et neutres, purifiées de leur contexte. Même les traces accidentelles – fragments de logo ou bouts d'étiquette – perdent leur signification. En dehors de toute narrativité, ses pièces créent une zone de contemplation pure.</div><div style='margin-bottom: 12px;'>Cette vision résulte d'une indifférence pour l'objet en tant qu'objet. L'œuvre de <strong>Kevin</strong> résiste à toute catégorisation : ready-made, sculpture, peinture minimaliste ou Color Field ? Elle entre dans un interstice terminologique pour inventer une nouvelle identité : « tôle, choc ».</div><div>Les traces de geste – enfoncements, blessures, cicatrices de soudure – communiquent à ses œuvres un aspect humain, une fragilité qui atténue leur aspect guerrier. L'œuvre devient un xylophone silencieux, une symphonie qui s'écoule dans l'espace.</div>",
        instagram: "https://www.instagram.com/kevinrouillard/",
        images: [
            { src: "img/Kevin-Rouillard_1.avif", caption: "" },
            { src: "img/Kevin-Rouillard_2.avif", caption: "" },
            { src: "img/Kevin-Rouillard_3.avif", caption: "" },
            { src: "img/Kevin-Rouillard_4.avif", caption: "" }
        ]
    }
};

// ---------------------------
// 2. Initialisierung & Parallax
// ---------------------------
const artists = document.querySelectorAll(".artist-box");
const boxTopArt = document.getElementById("box-top-artistes");
const boxMidArt = document.getElementById("box-mid-artistes");
const boxBottomArt = document.getElementById("box-bottom-artistes");
const greenDotsArt = document.getElementById("green-dots-artistes");

window.addEventListener("scroll", () => {
    const scroll = window.scrollY;

    // Parallax für allgemeine Elemente
    const elements = {
        "bientot-tag": [0.01, -0.02, 0],
        "event-box": [0, -0.0, 0, true],
        "box-top": [-0.0, -0.0, 0],
        "box-mid": [0.00, 0, 0],
        "box-bottom": [0.0, -0., 0],
        "green-dots": [0, 0, 0],
        "box-top-archives": [0.00, -0.00, 0],
            "archive-menu": [-0.00, 0.00, 0],
          "archive-socials": [0.0, -0.0, 0],
           "archive-main": [-0.00, 0.00, 0],
        "info-menu": [-0.00, 0.00, 0],
           "box-top-info": [0.00, 0.00, 0],
         "info-nav-box": [-0.00, 0.00, 0],
          "info-socials": [0, 0, 0],
            "box-bottom-info": [0.0, -0.0, 0],
          "box-bottom-info-archive": [0.0, -0.0, 0],
          "info-socials-info": [-0.0, 0.0, 0],
         "box-bottom-info-info": [0.00, -0.00, 0]
       
        
        
    
      
     
        
      
        
    };

 Object.keys(elements).forEach((id) => {
    const el = document.getElementById(id);
    if (el) {
        const [x, y, r, isScale] = elements[id];
        const isMobile = window.innerWidth <= 1024;

        if (isMobile) {
            // --- MOBILE LOGIK: Keine Animation auf Mobile ---
            el.style.transform = "none";
        } else if (x !== 0 || y !== 0 || r !== 0 || isScale) {
            // --- DESKTOP LOGIK (Nur bei nicht-null Werten) ---
            el.style.transform = isScale
                ? `translateY(${scroll * y}px) scale(${1 + scroll * 0.0001})`
                : `translate(${scroll * x}px, ${scroll * y}px) rotate(${r}deg)`;
        }
    }
});

// green-dots: sanfte X-Bewegung beim Scrollen, CSS translateY(95px) bleibt erhalten
const greenDots = document.getElementById("green-dots");
if (greenDots) {
    const gdMobile = window.innerWidth <= 1024;
    if (!gdMobile) {
        greenDots.style.transform = `translate(${scroll * 0.015}px, 95px)`;
    }
}

    // Parallax für Artistes-Seite
    const isMobile = window.innerWidth <= 1024;

    if (boxTopArt) {
        boxTopArt.style.transform = isMobile ? "none" : `translate(${scroll * -0.015}px, ${scroll * -0.01}px)`;
    }
    if (boxMidArt) {
        boxMidArt.style.transform = isMobile ? "none" : `translate(${scroll * 0.02}px, ${scroll * 0.005}px)`;
    }
    if (boxBottomArt) {
        boxBottomArt.style.transform = isMobile ? "none" : `translate(${scroll * -0.01}px, ${scroll * 0.015}px)`;
    }
    if (greenDotsArt) {
        greenDotsArt.style.transform = isMobile ? "none" : `translateX(${scroll * -0.02}px)`;
    }

    artists.forEach((box, index) => {
        box.dataset.pX = scroll * 0.02 * Math.sin(index);
        box.dataset.pY = scroll * 0.015 * Math.cos(index);
    });
});

// ---------------------------
// 3. Setup Artist-Boxen (Physics & Shadow)
// ---------------------------
// Farbige Ränder für Artist-Boxen
const borderColors = ["#ff1493", "#00FA9A", "#dfff00"]; // Rot, Grün, Gelb

artists.forEach((box) => {
    box.style.position = "absolute";
    box.style.top = `${Math.random() * (window.innerHeight - 200) + 50}px`;
    box.style.left = `${Math.random() * (window.innerWidth - 250) + 50}px`;

    // Zufällige Border-Farbe auswählen
    const randomBorderColor = borderColors[Math.floor(Math.random() * borderColors.length)];
    box.style.background = "#ffffff"; 
    
    // FARBIGER RAND (ohne Verlauf)
    box.style.boxShadow = `
        0 8px 20px rgba(0, 0, 0, 0.12),
        inset 0 0 0 3px ${randomBorderColor}
    `;

    // PHYSIK
    box.baseVX = (Math.random() - 0.5) * 0.8;
    box.baseVY = (Math.random() - 0.5) * 0.8;
    box.pushVX = 0;
    box.pushVY = 0;

    // VIER ECKEN
    const br = () => Math.floor(Math.random() * 50) + 20;
    box.style.borderRadius = `${br()}px ${br()}px ${br()}px ${br()}px`;
    
    box.style.overflow = "hidden";
    box.style.display = "flex";
    box.style.alignItems = "center";
    box.style.justifyContent = "center";
    box.style.padding = "15px";
    box.style.color = "black"; 
    box.style.fontWeight = "bold";
    box.style.textAlign = "center";
    box.style.cursor = "pointer";
    
box.style.fontFamily = "'Helvetica Now', Helvetica, sans-serif";
box.style.fontWeight = "900"; 
box.style.fontSize = "0.9rem";    // Größer
box.style.letterSpacing = "-0.05em"; // Buchstaben rücken extrem zusammen
box.style.lineHeight = "0.8";
// box.style.textTransform = "uppercase";

    
    box.style.display = "flex";
    box.style.alignItems = "center";
    box.style.justifyContent = "center";
    box.style.textAlign = "center";
    box.style.padding = "15px";
});

// ---------------------------
// 4. Maus-Schub & Animation Loop
// ---------------------------
artists.forEach((box) => {
    box.addEventListener("mousemove", (e) => {
        const pushStrength = 0.15;
        box.pushVX += e.movementX * pushStrength;
        box.pushVY += e.movementY * pushStrength;

        const maxPush = 5;
        box.pushVX = Math.max(-maxPush, Math.min(maxPush, box.pushVX));
        box.pushVY = Math.max(-maxPush, Math.min(maxPush, box.pushVY));
    });
});

function animate() {
    artists.forEach((box) => {
        let t = parseFloat(box.style.top);
        let l = parseFloat(box.style.left);

        t += box.baseVY + box.pushVY;
        l += box.baseVX + box.pushVX;

        const maxT = window.innerHeight - box.offsetHeight;
        const maxL = window.innerWidth - box.offsetWidth;

        if (t < 0 || t > maxT) {
            box.baseVY *= -1;
            box.pushVY *= -0.5;
            t = t < 0 ? 0 : maxT;
        }
        if (l < 0 || l > maxL) {
            box.baseVX *= -1;
            box.pushVX *= -0.5;
            l = l < 0 ? 0 : maxL;
        }

        box.pushVX *= 0.92;
        box.pushVY *= 0.92;

        box.style.top = `${t}px`;
        box.style.left = `${l}px`;

        const pX = parseFloat(box.dataset.pX) || 0;
        const pY = parseFloat(box.dataset.pY) || 0;
        box.style.transform = `translate(${pX}px, ${pY}px)`;
    });
    requestAnimationFrame(animate);
}
animate();

// ---------------------------
// 5. Overlay Logik (Öffnen/Schließen)
// ---------------------------
function openArtist(name) {
    const overlay = document.getElementById("artist-overlay");
    const container = document.getElementById("overlay-data");
    const contentBox = document.querySelector(".overlay-content");
    

    const data = (window.kirbyArtistData || []).find(a => a.title === name) || { text: "Plus d'infos à venir...", images: [] };

    // Trennung: Erstes Bild und der Rest
    const firstImageData = data.images[0] || null;
    const otherImagesData = data.images.slice(1);

    // Künstlerliste für Navigation (alphabetisch sortiert)
    const artistNames = (window.kirbyArtistData || []).map(a => a.title).sort((a, b) => a.localeCompare(b, 'fr'));
    const currentIndex = artistNames.indexOf(name);
    const prevArtist = currentIndex > 0 ? artistNames[currentIndex - 1] : artistNames[artistNames.length - 1];
    const nextArtist = currentIndex < artistNames.length - 1 ? artistNames[currentIndex + 1] : artistNames[0];

    // Update navigation button click handlers
    const prevBtn = document.querySelector('.artist-prev');
    const nextBtn = document.querySelector('.artist-next');
    if (prevBtn) prevBtn.onclick = () => openArtist(prevArtist);
    if (nextBtn) nextBtn.onclick = () => openArtist(nextArtist);
    
    // Set up currentArtistImages for the lightbox
    currentArtistImages = data.images || [];

    container.innerHTML = `
        <h1 style="text-transform: uppercase; font-size: clamp(2.5rem, 6vw, 4rem); margin: 0 0 25px 0; line-height: 1;">
            ${name}
        </h1>

        <div style="display: flex; gap: 30px; margin-bottom: 40px; align-items: center;">
            ${
                data.website
                    ? `
                <a href="${data.website}" target="_blank" class="artist-link" style="display: flex; align-items: center; gap: 6px; text-decoration: none; color: black; font-weight: bold; font-size: 0.9rem;">
                    <img src="${window.kirbyMediaUrl || '/media'}/img/website-icon.svg" style="width: 40px; height: 40px;"> <span>WEBSITE</span>
                </a>
            `
                    : ""
            }
            ${
                data.instagram
                    ? `
                <a href="${data.instagram}" target="_blank" class="artist-link" style="display: flex; align-items: center; gap: 8px; text-decoration: none; color: black; font-weight: bold; font-size: 0.9rem;">
                    <img src="${window.kirbyMediaUrl || '/media'}/img/instagram-icon.svg" style="width: 30px; height: 30px;"> <span>INSTAGRAM</span>
                </a>
            `
                    : ""
            }
        </div>

${
    firstImageData
        ? `
    <div style="margin-bottom: 40px; width: 100%;">
        <img src="${firstImageData.src}" 
             onclick="showFullImage('${firstImageData.src}')" 
             style="width: 100%; display: block; cursor: zoom-in; border: none;">
        
        ${
            firstImageData.caption && firstImageData.caption.trim() !== ""
                ? `
            <p style="color: #888; 
            font-size: 0.8rem; 
            line-height: 1.4; 
            margin-top: 10px; 
            font-style: italic; 
            text-align: right; 
            hyphens: auto; 
            letter-spacing: 1px;">
                ${firstImageData.caption}
            </p>
        `
                : ""
        }
    </div>
`
        : ""
}
     
  
${
    data.text
        ? `
    <div style="
        font-size: 1.2rem; 
        line-height: 1.7; 
        margin-bottom: 60px; 
        width: 100%;               
        text-align: justify;       
        hyphens: auto;             
        word-break: break-word;    
    ">
        ${data.text}
    </div>
`
        : `
    <div style="
        font-size: 1.2rem; 
        line-height: 1.7; 
        margin-bottom: 60px; 
        width: 100%;
        text-align: center;
        color: #888;
        font-style: italic;
    ">
        Plus d'infos à venir bientôt
    </div>
`
}

<div class="artist-gallery" style="display: flex; flex-direction: column; gap: 60px;">
    ${otherImagesData
        .map(
            (img) => `
        <div style="width: 100%;">
            <img src="${img.src}" 
                 onclick="showFullImage('${img.src}')" 
                 style="width: 100%; 
                 display: block; 
                 cursor: zoom-in; 
                 border: none;">
            
            ${
                img.caption && img.caption.trim() !== ""
                    ? `
                <p style="color: #888; 
                font-size: 0.8rem; 
                line-height: 1.4; 
                margin-top: 10px; 
                font-style: italic; 
                text-align: right; 
                hyphens: auto; 
                letter-spacing: 1px;">
                    ${img.caption}
                </p>
            `
                    : ""
            }
        </div>
    `
        )
        .join("")}
</div>

        <div style="margin-top: 80px; padding-bottom: 80px; display: flex; flex-direction: column; align-items: center; gap: 20px;">
            <div style="width: 60px; height: 3px; background: black;"></div>
          
        </div>
    `;

    overlay.classList.add("active"); document.body.style.overflow = "hidden";
    document.body.style.overflow = "hidden";

    setTimeout(() => {
        overlay.scrollTop = 0;
        if (container) container.scrollTop = 0;
        if (contentBox) contentBox.scrollTop = 0;
    }, 10); // 10 Millisekunden Verzögerung reichen oft aus
}

function closeOverlay() {
    document.getElementById("artist-overlay").classList.remove("active"); document.body.style.overflow = "auto"; // Fixed to use class;
}

// Keyboard navigation for Artist popup
let currentArtistName = "";

document.addEventListener("keydown", (e) => {
    const artistOverlay = document.getElementById("artist-overlay");
    const lightboxActive = document.getElementById("lightbox-overlay")?.style.display === "flex";
    
    // Check if artist overlay is visible
    if (!artistOverlay.classList.contains("active")) return;
    
    if (e.key === "Escape") {
        if (lightboxActive) {
            closeLightbox();
        } else {
            closeOverlay();
        }
        return;
    }
    
    // Only allow artist popup navigation if lightbox is NOT active
    if (!lightboxActive) {
        if (e.key === "ArrowRight") {
            document.querySelector('.artist-next')?.click();
        }
        if (e.key === "ArrowLeft") {
            document.querySelector('.artist-prev')?.click();
        }
    }
});

// Äußere Navigationspfeile für Artist-Pop-up erstellen
function createArtistNavArrows(prevArtist, nextArtist) {
    // Zuerst alle existierenden Pfeile entfernen
    removeArtistNavArrows();
    
    // Linker Pfeil (vorheriger Künstler)
    const prevArrow = document.createElement('div');
    prevArrow.className = 'artist-nav-arrow prev';
    prevArrow.innerHTML = '←';
    prevArrow.onclick = () => openArtist(prevArtist);
    prevArrow.title = `Vorheriger: ${prevArtist}`;
    
    // Rechter Pfeil (nächster Künstler)
    const nextArrow = document.createElement('div');
    nextArrow.className = 'artist-nav-arrow next';
    nextArrow.innerHTML = '→';
    nextArrow.onclick = () => openArtist(nextArtist);
    nextArrow.title = `Nächster: ${nextArtist}`;
    
    // Pfeile zum Body hinzufügen
    document.body.appendChild(prevArrow);
    document.body.appendChild(nextArrow);
}

// Äußere Navigationspfeile entfernen
function removeArtistNavArrows() {
    const existingArrows = document.querySelectorAll('.artist-nav-arrow');
    existingArrows.forEach(arrow => arrow.remove());
}

// Äußere Navigationspfeile für Archive-Pop-up erstellen
function createArchiveNavArrows(prevId, nextId) {
    // Zuerst alle existierenden Pfeile entfernen
    removeArchiveNavArrows();
    
    // Linker Pfeil (vorheriges Event)
    const prevArrow = document.createElement('div');
    prevArrow.className = 'archive-nav-arrow prev';
    prevArrow.innerHTML = '←';
    prevArrow.onclick = () => openArchivePopup(prevId);
    prevArrow.title = `Vorheriges Event`;
    
    // Rechter Pfeil (nächstes Event)
    const nextArrow = document.createElement('div');
    nextArrow.className = 'archive-nav-arrow next';
    nextArrow.innerHTML = '→';
    nextArrow.onclick = () => openArchivePopup(nextId);
    nextArrow.title = `Nächstes Event`;
    
    // Pfeile zum Body hinzufügen
    document.body.appendChild(prevArrow);
    document.body.appendChild(nextArrow);
}

// Äußere Navigationspfeile für Archive entfernen
function removeArchiveNavArrows() {
    const existingArrows = document.querySelectorAll('.archive-nav-arrow');
    existingArrows.forEach(arrow => arrow.remove());
}

document.addEventListener("click", (e) => {
    const overlay = document.getElementById("artist-overlay");
    const closeBox = document.querySelector(".artist-close-button");

    if (e.target === overlay || e.target === closeBox) {
        closeOverlay();
    }
    
    // Artist navigation buttons
    const artistCloseBtn = e.target.closest('.artist-close-button');
    if (artistCloseBtn) {
        closeOverlay();
    }
    
    // Get current artist from the overlay to determine prev/next
    const artistOverlay = document.getElementById("artist-overlay");
            if (artistOverlay.classList.contains("active")) {
        const artistName = document.querySelector("#overlay-data h1")?.textContent?.trim();
        if (artistName) {
            const artistNames = (window.kirbyArtistData || []).map(a => a.title).sort((a, b) => a.localeCompare(b, 'fr'));
            const currentIndex = artistNames.indexOf(artistName);
            
            // Check if prev button was clicked
            if (e.target.closest('.artist-prev')) {
                const prevArtist = currentIndex > 0 ? artistNames[currentIndex - 1] : artistNames[artistNames.length - 1];
                openArtist(prevArtist);
            }
            
            // Check if next button was clicked
            if (e.target.closest('.artist-next')) {
                const nextArtist = currentIndex < artistNames.length - 1 ? artistNames[currentIndex + 1] : artistNames[0];
                openArtist(nextArtist);
            }
        }
    }

    const infoOverlay = document.getElementById("info-overlay");
    const infoCloseBox = document.querySelector(".info-close-box");

    if (e.target === infoOverlay || e.target === infoCloseBox) {
        closeInfoOverlay();
    }

    const artistBox = e.target.closest(".artist-box");
    if (artistBox) {
        e.preventDefault();
        openArtist(artistBox.innerText.trim());
    }

    const sidebarLink = e.target.closest(".sidebar-list a");
    if (sidebarLink) {
        e.preventDefault();
        openArtist(sidebarLink.innerText.trim());
    }

    // Event box click handler for "plus d'information"
    const eventBox = e.target.closest("#event-box");
    if (eventBox && window.kirbyEventData?.showPopup && !window.kirbyEventData?.annule) {
        e.preventDefault();
        openEvent();
    }
});

// ---------------------------
// 6. Sidebar & Mobile Setup
// ---------------------------
function setupSidebar() {
    const sidebarList = document.querySelector(".sidebar-list");
    if (!sidebarList) return;

    // Use kirbyArtistData for consistent sorting across sidebar and navigation
    const artistNames = (window.kirbyArtistData || []).map(a => a.title).sort((a, b) => a.localeCompare(b, 'fr'));

    sidebarList.innerHTML = artistNames.map((name) => `<li><a href="#" data-artist="${name}">${name}</a></li>`).join("");

    // Click on sidebar artist name triggers overlay
    sidebarList.querySelectorAll('a[data-artist]').forEach(a => {
        a.addEventListener('click', (e) => {
            e.preventDefault();
            openArtist(a.dataset.artist);
        });
    });
}

function setupMobileMenu() {
    const handle = document.querySelector(".sidebar-handle");
    const sidebar = document.querySelector(".artist-sidebar");
    if (handle && sidebar) {
        handle.addEventListener("click", (e) => {
            e.stopPropagation();
            sidebar.classList.toggle("active");
        });
        document.addEventListener("click", (e) => {
            if (!sidebar.contains(e.target) && !handle.contains(e.target)) {
                sidebar.classList.remove("active");
            }
        });
    }
}

window.addEventListener("DOMContentLoaded", () => {
    setupSidebar();
    setupMobileMenu();
});

function showFullImage(src) {
    const lb = document.getElementById("lightbox-overlay");
    const lbImg = document.getElementById("lightbox-img");

    // Speichert den Index des aktuell angeklickten Bildes
    currentArtistImgIndex = currentArtistImages.findIndex(img => img.src === src);

    lbImg.src = src;
    lb.style.display = "flex";
}

// Artist Lightbox Functions
function closeLightbox() {
    document.getElementById("lightbox-overlay").style.display = "none";
}

function prevLightboxImage() {
    if (currentArtistImages.length === 0) return;
    currentArtistImgIndex = (currentArtistImgIndex - 1 + currentArtistImages.length) % currentArtistImages.length;
    const imgData = currentArtistImages[currentArtistImgIndex];
    document.getElementById("lightbox-img").src = imgData.src;
}

function nextLightboxImage() {
    if (currentArtistImages.length === 0) return;
    currentArtistImgIndex = (currentArtistImgIndex + 1) % currentArtistImages.length;
    const imgData = currentArtistImages[currentArtistImgIndex];
    document.getElementById("lightbox-img").src = imgData.src;
}

// Keyboard navigation for Artist Lightbox
document.addEventListener("keydown", (e) => {
    const lb = document.getElementById("lightbox-overlay");
    if (lb.style.display !== "flex") return;
    
    if (e.key === "Escape") {
        closeLightbox();
    }
    if (e.key === "ArrowRight") {
        nextLightboxImage();
    }
    if (e.key === "ArrowLeft") {
        prevLightboxImage();
    }
});

// 1. Funktion zum Öffnen des Events (Daten aus window.kirbyEventData via home.php)
function openEvent() {
    const overlay = document.getElementById("event-overlay");
    const innerContainer = document.getElementById("event-inner-content");
    const data = window.kirbyEventData || {};

    if (!overlay || !innerContainer) return;

    innerContainer.innerHTML = `
    <div id="event-top-anchor" style="height: 1px;"></div>
        <hr id="event-top" style="border:0; border-top:3px solid black; margin: 0 0 clamp(0.3rem, 1.5vw, 1rem) 0; width: 100%;">
        
        <h1 style="text-transform: uppercase; font-size: clamp(2.5rem, 6vw, 4rem); margin: 0 0 25px 0; line-height: 1;${data.annule ? ' text-decoration: line-through; text-decoration-color: red; text-decoration-thickness: 4px;' : ''}">
            ${data.title || "Événement"}
        </h1>
        ${data.subtitle ? `<p style="font-size: clamp(1rem, 2.5vw, 1.5rem); margin: -10px 0 25px 0; line-height: 1.3; font-style: italic;">${data.subtitle}</p>` : ""}

        <div style="font-weight: bold; margin-bottom: 40px; line-height: 1.6; text-transform: uppercase; font-size: 0.9rem;">
            ${data.lieu ? `<p><span style="font-weight: bold">Lieu</span>: <span style="font-weight: normal">${data.lieu}</span></p>` : ""}
            ${data.date ? `<p style="${data.annule ? 'text-decoration: line-through; text-decoration-color: red; text-decoration-thickness: 4px;' : ''}"><span style="font-weight: bold">Date</span>: <span style="font-weight: normal">${data.date}</span></p>` : ""}
            ${data.vernissage ? `<p><span style="font-weight: bold">Vernissage</span>: <span style="font-weight: normal">${data.vernissage}</span></p>` : ""}
        </div>

        ${data.annule && data.annuleText ? `<p style="color: red; font-weight: bold; text-transform: uppercase; font-size: clamp(1.2rem, 3vw, 2rem); margin: -25px 0 40px 0;">${data.annuleText}</p>` : ""}

        ${
            data.image
                ? `
            <div style="margin-bottom: 40px; width: 100%;">
                <img src="${data.image}" style="width:100%; border:none; display: block;">
            </div>
        `
                : ""
        }

        <div style="text-align: left; font-size: 1.2rem; line-height: 1.7; word-break: break-word;">
            ${data.text || ""}
        </div>

        <div style="margin-top: 100px; padding-bottom: 20px; display: flex; flex-direction: column; align-items: center;">
            <div style="width: 60px; height: 3px; background: black;"></div>
        </div>
    `;
    overlay.classList.add("active");
    document.body.style.overflow = "hidden";

    // Scroll-Fix analog zu Artist
    setTimeout(() => {
        overlay.scrollTop = 0;
    }, 10);
}

// Schließ-Logik (X-Box oder Klick auf verschwommenen Hintergrund)
document.addEventListener("click", (e) => {
    const overlay = document.getElementById("event-overlay");
    const closeBox = e.target.closest(".close-event-box");
    const artistCloseBtn = e.target.closest('.artist-close-button');

    if (e.target === overlay || closeBox || artistCloseBtn) {
        overlay.classList.remove("active");
        document.body.style.overflow = "auto";
    }
});

// ESC-Taste schließt das Event-Pop-up
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
        const overlay = document.getElementById("event-overlay");
        if (overlay && overlay.classList.contains("active")) {
            overlay.classList.remove("active");
            document.body.style.overflow = "auto";
        }
    }
});


 

// 2. Kern-Funktion: Popup öffnen (mit deinen neuen IDs)
function openArchivePopup(id) {
    // Build lookup from window.kirbyArchiveData (Kirby-generierte URLs)
    const allArchiveItems = {};
    Object.values(window.kirbyArchiveData || {}).forEach(category => {
        category.forEach(item => { allArchiveItems[item.id] = item; });
    });
    const data = allArchiveItems[id];
    if (!data) return;
    
    // Track current archive ID for navigation
    currentArchiveId = id;
    
    currentGalleryImages = data.images || [];

    const overlay = document.getElementById("archive-overlay");
    const target = document.getElementById("archive-content-target");
    const wrapper = document.querySelector(".archive-popup-wrapper");

    if (!overlay || !target) return;

    // Combine all IDs for navigation (expositions, performances, vhs)
    const allIds = Object.keys(allArchiveItems);
    const currentIndex = allIds.indexOf(id);
    const prevId = currentIndex > 0 ? allIds[currentIndex - 1] : allIds[allIds.length - 1];
    const nextId = currentIndex < allIds.length - 1 ? allIds[currentIndex + 1] : allIds[0];

    
    target.innerHTML = `
        <div class="archive-inner-layout">
            <h1 style="font-size: 4rem; text-transform: uppercase; margin-bottom: 30px; line-height:0.9;">${data.title}</h1>
            
            <p style="font-size: 1.2rem; font-weight: bold;  margin-bottom: 30px;text-align: justify;    hyphens: auto;             
            word-break: break-word; width: 100%;">${data.description}</p>
            
              <p style="color: #0047ff; font-size:1rem; font-weight: bold; margin-top: 20px; margin-bottom: 35px;">${data.info}</p>
            
            ${data.flyer ? `
                <div class="archive-flyer-container" style="margin-bottom: 30px; cursor: zoom-in;">
                    <img src="${data.flyer}" alt="Flyer ${data.title}" 
                         style="width: 100%; max-height: 600px; object-fit: contain;"
                         onclick="openLightboxArchive(0)">
                </div>
            ` : ''}
          
            
            <div style="
            width: 100%;   
            text-align: justify;   
            hyphens: auto;             
            word-break: break-word; 
            line-height: 1.7; 
            font-size: 1.2rem; 
            margin-bottom: 30px;">
                ${data.text}
            </div>
            
            
    
       
                   
         

            <div class="archive-gallery-grid">
                ${data.images
                    .map(
                        (img) => `
                    <div class="archive-img-box">
                        <img src="${img.src}" alt="${img.caption}" style="width:100%; ">
                        <p style="font-size: 0.8rem; margin-top: 10px; text-transform: uppercase;">${img.caption}</p>
                    </div>
                    
                    
                `
                    )
                    .join("")}
            </div>
        </div>
        
           <div style="margin-top: 80px; padding-bottom: 80px; display: flex; flex-direction: column; align-items: center; gap: 20px;">
            <div style="width: 60px; height: 3px; background: black;"></div>
          
        </div>
    `;

    overlay.classList.add("active");
    document.body.style.overflow = "hidden";
    
    // --- DER RESET-FIX WIE IN OPENARTIST ---
    setTimeout(() => {
        if (overlay) overlay.scrollTop = 0;
        if (wrapper) wrapper.scrollTop = 0;
        if (target) target.scrollTop = 0;
    }, 10);
}

// 3. Initialisierung
document.addEventListener("DOMContentLoaded", () => {
    const scrollContainer = document.getElementById("col-dates");
    const yearMarkers = document.querySelectorAll(".year-marker");
    const archiveOverlay = document.getElementById("archive-overlay");
   
    const closeBtn = document.querySelector(".archive-close-button");

    // --- AUTOMATISCHE LINIEN ---
    document.querySelectorAll(".line-container").forEach((container) => {
        if (container.children.length === 0) {
            for (let i = 0; i < 12; i++) {
                const line = document.createElement("div");
                line.className = "line";
                container.appendChild(line);
            }
        }
    });

    // --- HIGHLIGHT BEIM SCROLLEN ---
    const highlightYear = () => {
        if (!scrollContainer) return;
        const triggerPoint = scrollContainer.getBoundingClientRect().top + 150;

        yearMarkers.forEach((marker) => {
            const markerPos = marker.getBoundingClientRect().top;
            if (Math.abs(markerPos - triggerPoint) < 50) {
                yearMarkers.forEach((m) => m.classList.remove("active"));
                marker.classList.add("active");
            }
        });
    };
    if (scrollContainer) scrollContainer.addEventListener("scroll", highlightYear);

    // --- 4-SPALTEN-SYNC (Einseitig: Nur Zeitstrahl synchronisiert andere) ---
    const colDates = document.getElementById("col-dates");
    const colExpo = document.getElementById("col-expo");
    const colPerf = document.getElementById("col-perf");
    const colVhs = document.getElementById("col-vhs");
    
    let isScrolling = false;
    
    // Nur der Zeitstrahl synchronisiert die anderen Spalten
    if (colDates) {
        colDates.addEventListener("scroll", () => {
            if (isScrolling) return;
            isScrolling = true;
            const scrollTop = colDates.scrollTop;
            if (colExpo) colExpo.scrollTop = scrollTop;
            if (colPerf) colPerf.scrollTop = scrollTop;
            if (colVhs) colVhs.scrollTop = scrollTop;
            setTimeout(() => {
                isScrolling = false;
            }, 10);
        });
    }

    // --- CLICK EVENTS (Items & Navigation) ---
    document.querySelectorAll(".archive-item").forEach((item) => {
        item.addEventListener("click", () => {
            const id = item.getAttribute("data-id");
            if (id) openArchivePopup(id);
        });
    });

    document.querySelectorAll(".year-marker, .line").forEach((el) => {
        el.addEventListener("click", () => {
            const parentCol = el.closest(".scroll-column");
            if (parentCol) {
                const targetPos = el.offsetTop - parentCol.offsetTop - 50;
                parentCol.scrollTo({ top: targetPos, behavior: "smooth" });
            }
        });
    });

    // --- SCHLIESSEN LOGIK ---
    if (closeBtn && archiveOverlay) {
        closeBtn.addEventListener("click", () => {
            archiveOverlay.classList.remove("active");
            document.body.style.overflow = "auto";
        });
        archiveOverlay.addEventListener("click", (e) => {
            if (!archiveOverlay.contains(e.target) || e.target === archiveOverlay) {
                archiveOverlay.classList.remove("active");
                document.body.style.overflow = "auto";
            }
        });
    }

    // --- NEUE NAVIGATIONSPFEILE IM POPUP (IN HTML) ---
    document.querySelector('.archive-prev')?.addEventListener('click', () => {
        const allArchiveItems = {};
        Object.values(window.kirbyArchiveData || {}).forEach(cat => cat.forEach(item => { allArchiveItems[item.id] = item; }));
        const allIds = Object.keys(allArchiveItems);
        const currentIndex = allIds.indexOf(currentArchiveId);
        const prevId = currentIndex > 0 ? allIds[currentIndex - 1] : allIds[allIds.length - 1];
        openArchivePopup(prevId);
    });

    document.querySelector('.archive-next')?.addEventListener('click', () => {
        const allArchiveItems = {};
        Object.values(window.kirbyArchiveData || {}).forEach(cat => cat.forEach(item => { allArchiveItems[item.id] = item; }));
        const allIds = Object.keys(allArchiveItems);
        const currentIndex = allIds.indexOf(currentArchiveId);
        const nextId = currentIndex < allIds.length - 1 ? allIds[currentIndex + 1] : allIds[0];
        openArchivePopup(nextId);
    });

    // --- KEYBOARD NAVIGATION FÜR ARCHIV POPUP ---
    document.addEventListener('keydown', (e) => {
        // Only process archive popup navigation if lightbox is NOT active
        const lightboxActive = document.getElementById('lightbox-archive-overlay')?.classList.contains('active');
        
        if (!archiveOverlay.classList.contains('active')) return;

        if (e.key === "Escape") {
            if (lightboxActive) {
                // Close lightbox first
                document.getElementById('lightbox-archive-overlay').classList.remove('active');
            } else {
                // Close archive popup
                archiveOverlay.classList.remove("active");
                document.body.style.overflow = "auto";
                removeArchiveNavArrows();
            }
            return;
        }
        
        // Only allow archive navigation if lightbox is not active
        if (!lightboxActive) {
            if (e.key === "ArrowRight") {
                document.querySelector('.archive-next')?.click();
            }
            if (e.key === "ArrowLeft") {
                document.querySelector('.archive-prev')?.click();
            }
        }
    });
});

// 1. Die Funktion zum Befüllen der Lightbox
function openLightboxArchive(index) {
    currentImgIndex = index;
    const imgData = currentGalleryImages[currentImgIndex];
    
    const lbImg = document.getElementById('lightbox-archive-img');
    const lbCaption = document.getElementById('lightbox-archive-caption');
    
    if (lbImg && imgData) {
        lbImg.src = imgData.src;
        lbCaption.innerText = imgData.caption || "";
        document.getElementById('lightbox-archive-overlay').classList.add('active');
    }
}

// 2. Integration in DOMContentLoaded
document.addEventListener('DOMContentLoaded', () => {
    
    // Schließen bei Klick in den leeren Bereich
const lbArchiveOverlay = document.getElementById('lightbox-archive-overlay');

if (lbArchiveOverlay) {
    lbArchiveOverlay.addEventListener('click', (e) => {
        // e.target ist das Element, auf das geklickt wurde.
        // Wenn es das Overlay selbst ist (und nicht das Bild oder ein Pfeil), schließen wir.
        if (e.target === lbArchiveOverlay) {
            lbArchiveOverlay.classList.remove('active');
            // Optional: Wenn das Archiv-Popup auch noch offen ist, 
            // lassen wir den Body-Overflow auf 'hidden'.
        }
    });
}
    
    // Klick auf ein Bild im Archiv-Inhalt abfangen
    const archiveTarget = document.getElementById('archive-content-target');
    if (archiveTarget) {
        archiveTarget.addEventListener('click', (e) => {
            if (e.target.tagName === 'IMG') {
                const clickedSrc = e.target.getAttribute('src');
                currentImgIndex = currentGalleryImages.findIndex(img => img.src === clickedSrc);
                if (currentImgIndex !== -1) {
                    openLightboxArchive(currentImgIndex);
                }
            }
        });
    }

    // Navigation: Weiter
    document.querySelector('.lightbox-archive-next')?.addEventListener('click', () => {
        currentImgIndex = (currentImgIndex + 1) % currentGalleryImages.length;
        openLightboxArchive(currentImgIndex);
    });

    // Navigation: Zurück
    document.querySelector('.lightbox-archive-prev')?.addEventListener('click', () => {
        currentImgIndex = (currentImgIndex - 1 + currentGalleryImages.length) % currentGalleryImages.length;
        openLightboxArchive(currentImgIndex);
    });

    // Schließen
    document.querySelector('.lightbox-archive-close')?.addEventListener('click', () => {
        document.getElementById('lightbox-archive-overlay').classList.remove('active');
    });

    // Tastatur-Steuerung (Optional aber empfohlen)
    document.addEventListener('keydown', (e) => {
        const lb = document.getElementById('lightbox-archive-overlay');
        if (!lb.classList.contains('active')) return;

        if (e.key === "ArrowRight") document.querySelector('.lightbox-archive-next').click();
        if (e.key === "ArrowLeft") document.querySelector('.lightbox-archive-prev').click();
        if (e.key === "Escape") lb.classList.remove('active');
    });
});




// Timeline Events auf dem Zeitstrahl anzeigen
async function loadTimelineEvents() {
    try {
        const response = await fetch('events-data.json');
        const data = await response.json();
        
        // Alle Events zusammenfassen
        const allEvents = [
            ...data.performances.map(e => ({...e, type: 'performance'})),
            ...data.vhs.map(e => ({...e, type: 'vhs'})),
            ...data.expositions.map(e => ({...e, type: 'exposition'}))
        ];
        
        // Events nach Jahr gruppieren
        const eventsByYear = {};
        allEvents.forEach(event => {
            if (!eventsByYear[event.year]) {
                eventsByYear[event.year] = [];
            }
            eventsByYear[event.year].push(event);
        });
        
        // Für jede Jahresgruppe die Events auf den Linien positionieren
        document.querySelectorAll('.year-group').forEach(yearGroup => {
            const yearMarker = yearGroup.querySelector('.year-marker');
            const lineContainer = yearGroup.querySelector('.line-container');
            
            if (!yearMarker || !lineContainer) return;
            
            const year = parseInt(yearMarker.textContent);
            const yearEvents = eventsByYear[year] || [];
            
            // Linien holen und sicherstellen, dass genau 12 vorhanden sind
            let lines = lineContainer.querySelectorAll('.line');
            
            // Falls weniger als 12 Linien vorhanden sind, erstelle sie
            if (lines.length < 12) {
                lineContainer.innerHTML = '';
                for (let i = 0; i < 12; i++) {
                    const line = document.createElement('div');
                    line.className = 'line';
                    line.setAttribute('data-month', i + 1); // Monat 1-12
                    lineContainer.appendChild(line);
                }
                lines = lineContainer.querySelectorAll('.line');
            }
            
            // Events auf die entsprechenden Monats-Linien positionieren
            yearEvents.forEach(event => {
                // Monate sind umgekehrt: Dezember ist oben, Januar ist unten
                const monthIndex = 12 - event.month; // Dezember=0, Januar=11
                if (monthIndex >= 0 && monthIndex < lines.length) {
                    const line = lines[monthIndex];
                    
                    // Event-Marker erstellen
                    const eventMarker = document.createElement('div');
                    eventMarker.className = 'timeline-event-marker';
                    eventMarker.setAttribute('data-event-id', event.id);
                    eventMarker.setAttribute('data-event-type', event.type);
                    eventMarker.title = `${event.name} (${event.month}/${event.year})`;
                    
                    // Farbe basierend auf Kategorie
                    let markerColor = '#0047ff'; // Standard: blau
                    if (event.type === 'performance') markerColor = '#207b4f'; // grün
                    if (event.type === 'vhs') markerColor = '#ff3333'; // rot
                    if (event.type === 'exposition') markerColor = '#ffcc00'; // gelb
                    
                    eventMarker.style.cssText = `
                        width: 12px;
                        height: 12px;
                        background: ${markerColor};
                        border-radius: 50%;
                        position: absolute;
                        right: -20px;
                        top: 50%;
                        transform: translateY(-50%);
                        cursor: pointer;
                        transition: transform 0.2s, box-shadow 0.2s;
                        z-index: 10;
                        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                    `;
                    
                    // Hover-Effekt
                    eventMarker.addEventListener('mouseenter', () => {
                        eventMarker.style.transform = 'translateY(-50%) scale(1.5)';
                        eventMarker.style.boxShadow = '0 4px 8px rgba(0,0,0,0.3)';
                    });
                    
                    eventMarker.addEventListener('mouseleave', () => {
                        eventMarker.style.transform = 'translateY(-50%) scale(1)';
                        eventMarker.style.boxShadow = '0 2px 4px rgba(0,0,0,0.2)';
                    });
                    
                    // Klick öffnet das Event
                    eventMarker.addEventListener('click', (e) => {
                        e.stopPropagation();
                        openArchivePopup(event.id);
                    });
                    
                    // Position relativ zur Linie
                    line.style.position = 'relative';
                    line.appendChild(eventMarker);
                }
            });
        });
        
        console.log('Timeline Events geladen:', allEvents.length, 'Events');
    } catch (error) {
        console.error('Fehler beim Laden der Timeline Events:', error);
    }
}

// Timeline Events laden wenn DOM bereit ist
document.addEventListener('DOMContentLoaded', () => {
    // loadTimelineEvents(); — events-data.json existiert nicht im Kirby-Projekt
});

const infoData = {
    apropos: {
        title: "À PROPOS",
        content: `
            <img src="img/Le-Houloc_La_Courneuve_1.jpg" style="width:100%; border-radius: 20px; margin-top: 20px; margin-bottom:20px;">
            <p style="font-size: 1.2rem; line-height: 1.7; text-align: justify; hyphens: auto;">Le Houloc est une association loi 1901 ayant pour objet le soutien de la création et de la recherche artistique, ainsi que sa diffusion.</p>
            <p style="font-size: 1.2rem; line-height: 1.7; text-align: justify; hyphens: auto;">Le Houloc a été créé en 2016 par un ensemble d'artistes émergents, désireux de travailler ensemble, de partager recherches et savoirs. Installée dans une ancienne menuiserie d'Aubervilliers, l'association a rassemblé au fil des années 22 artistes poursuivant chacun des pratiques singulières, allant de la sculpture à la photographie en passant par la peinture, l'écriture, ou encore l'installation et la vidéo. Cet éventail pluridisciplinaire est le socle sur lequel repose une volonté d'échange et de mise en commun des points de vue et des compétences dans le but de tirer profit de leur complémentarité.</p>
            <p style="font-size: 1.2rem; line-height: 1.7; text-align: justify; hyphens: auto;">Le Houloc a déménagé début 2026 à La Courneuve, dans un nouveau lieu plus vaste. L'association compte aujourd'hui 33 artistes et continue de s'organiser selon la même dynamique fondatrice : un espace géré par les artistes eux-mêmes, composé d'ateliers personnels et partagés dont les spécificités permettent à chacun d'expérimenter, d'approfondir différentes techniques et de mener à terme ses projets. Un espace dédié aux expositions offre la possibilité d'une ouverture au-delà de l'association, permettant à ses membres de partager leurs recherches et d'accueillir des propositions émanant de l'extérieur.</p>
            <p style="font-size: 1rem; line-height: 1.7; text-align: justify; hyphens: auto; font-style: italic; padding-bottom: 3rem;">* Le houloc est un singe homininoïde de la famille des hylobatidés.</p>
        `
    },
    presse: {
        title: "PRESSE",
        content: `
            <div class="presse-container" style="display: flex; flex-direction: column; gap: 40px;">
                
<div class="presse-item" style="display: flex; align-items: flex-start; gap: 25px; margin-top: 20px; padding-bottom: 30px; border-bottom: 1px solid #eee;">
<img src="img/presse-atelier-collectif-2024.jpg" style="width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;">LE HOULOC, UN ATELIER COLLECTIF FACE À L'INCERTITUDE DE SON AVENIR</h3>
                        <small style="color: #666;">Par Thibault Bissirier - 11/12/2024</small>
<p style="margin-top: 12px; font-size: .95rem; line-height: 1.7; text-align: justify; hyphens: auto;">"Après huit ans passés à Aubervilliers, les artistes du Houloc sont contraints de quitter leurs locaux en 2025. Un tournant pour ce collectif qui doit, comme beaucoup d'ateliers basés en banlieue parisienne, se plier à la pression immobilière des promoteurs."</p>
                        <a href="https://laperle-paris.com/article_actualites/le-houloc-un-atelier-collectif-face-a-lincertitude-de-son-avenir/" target="_blank" style="color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;">Lire l'article →</a>
                    </div>
                </div>

<div class="presse-item" style="display: flex; align-items: flex-start; gap: 25px; padding-bottom: 30px; border-bottom: 1px solid #eee;">
<img src="img/presse-artais-art-contemporain-2022.jpg" style="width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;">LE HOULOC - ARTAIS ART CONTEMPORAIN</h3>
                        <small style="color: #666;">Par Alexia Pierre - 29/09/2022</small>
                        <p style="margin-top: 12px; font-size: 0.95rem; line-height: 1.6; text-align: justify; hyphens: auto;">"Un tabouret s'octroie le rôle de piédestal. Un fauteuil celui de chevalet. Sur chacun des meubles ainsi réinventés, une œuvre repose en équilibre. Le Houloc s'est infiltré loin des murs de son refuge, ancienne menuiserie d'Aubervilliers."</p>
                        <a href="Presse/Le Houloc - Artais Artcontemporain - 29 septembre 2022.pdf" target="_blank" style="color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;">📄 Télécharger le PDF</a>
                    </div>
                </div>

<div class="presse-item" style="display: flex; align-items: flex-start; gap: 25px; padding-bottom: 30px; border-bottom: 1px solid #eee;">
<img src="img/presse-partir-du-lieu-malakoff-2022.jpg" style="width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;">PARTIR DU LIEU</h3>
                        <small style="color: #666;">Par Aude Cartier - 22/01/2022</small>
                        <p style="margin-top: 12px; font-size: 0.95rem; line-height: 1.6; text-align: justify; hyphens: auto;">"De fait, l'invitation du centre d'art au Houloc pour investir le site de la maison des arts vient naturellement poursuivre ce travail d'observation en lien avec la pratique des collectifs. Le titre de leur projet « Partir du lieu » dévoile une complicité qu'iels nous proposent."</p>
                        <a href="Presse/DP_Houloc_29_11_2021.pdf" target="_blank" style="color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;">📄 Télécharger le PDF</a>
                    </div>
                </div>

<div class="presse-item" style="display: flex; align-items: flex-start; gap: 25px; padding-bottom: 30px; border-bottom: 1px solid #eee;">
<img src="img/presse-rebelote-quatre-manches-2020.jpg" style="width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;">REBELOTE EN QUATRE MANCHES</h3>
                        <small style="color: #666;">Par Sandra Barré - 11/07/2020</small>
                        <p style="margin-top: 12px; font-size: 0.95rem; line-height: 1.6; text-align: justify; hyphens: auto;">"Comment bien se sortir du confinement ? Les quatre manches de l'exposition Rebelote au Houloc mélangent chaque semaine les cartes (quatre commissaires, dix-neuf artistes), rappelant le plaisir du jeu et la richesse des rencontres."</p>
                        <a href="https://www.artpress.com/2020/07/11/rebelote-en-quatre-manches/" target="_blank" style="color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;">Lire l'article →</a>
                    </div>
                </div>

<div class="presse-item" style="display: flex; align-items: flex-start; gap: 25px; padding-bottom: 30px; border-bottom: 1px solid #eee;">
<img src="img/presse-banlieue-espace-liberte-2021.jpg" style="width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;">LA BANLIEUE, ESPACE DE LIBERTÉ POUR L'ART</h3>
                        <small style="color: #666;">Par Roxana Azimi, Magali Lesauvage et Marine Vazzoler - 22/01/2021</small>
                        <p style="margin-top: 12px; font-size: 0.95rem; line-height: 1.6; text-align: justify; hyphens: auto;">"Si depuis plusieurs décennies déjà, les lieux d'art autour de Paris sont d'indispensables sémaphores de la création, ils ont longtemps été isolés de leur contexte. Aujourd'hui, la périphérie n'est plus à considérer comme un « territoire vierge à conquérir », mais un espace d'expérimentation et d'imaginaires privilégié."</p>
                        <a href="Presse/QDA_2021-01-22.pdf" target="_blank" style="color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;">📄 Télécharger le PDF</a>
                    </div>
                </div>

<div class="presse-item" style="display: flex; align-items: flex-start; gap: 25px; padding-bottom: 30px; border-bottom: 1px solid #eee;">
<img src="img/presse-sutures-pour-raccords-2020.jpg" style="width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;">SUTURES POUR RACCORDS</h3>
                        <small style="color: #666;">Par Arnaud Idelon - 12/11/2020</small>
                        <p style="margin-top: 12px; font-size: 0.95rem; line-height: 1.6; text-align: justify; hyphens: auto;">"Et puis elle vient, enfin elle vient, furieuse et invoquée, elle vient, dans nos corps rendus tacites et les gestes que l'on lance dans le cube, dans les rondes et demies-lunes, elle vient la danse, comme trop retenue."</p>
                        <a href="https://yaci-international.com/sutures-pour-raccords/" target="_blank" style="color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;">Lire l'article →</a>
                    </div>
                </div>

<div class="presse-item" style="display: flex; align-items: flex-start; gap: 25px; padding-bottom: 30px; border-bottom: 1px solid #eee;">
<img src="img/presse-succes-houloc-2020.jpg" style="width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;">AUBERVILLIERS, LE SUCCÈS DU "HOULOC"</h3>
                        <small style="color: #666;">Par Marianne Dollo - 31/08/2020</small>
                        <p style="margin-top: 12px; font-size: 0.95rem; line-height: 1.6; text-align: justify; hyphens: auto;">"Cet éventail pluridisciplinaire est le fondement de l'état d'esprit des protagonistes animés par une volonté farouche de mutualisation, eux diraient plutôt mise en commun, de leurs compétences, mettant ainsi leurs complémentarités au service de la création et de la créativité."</p>
                        <a href="https://www.yellowoverpurple.com/blog/aubervilliers-le-succes-du-houloc-atelier-collectif-de-17-artistes-qui-reinventent-en-continu-les-cooperations-au-service-de-la-creation/" target="_blank" style="color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;">Lire l'article →</a>
                    </div>
                </div>

<div class="presse-item" style="display: flex; align-items: flex-start; gap: 25px; padding-bottom: 30px; border-bottom: 1px solid #eee;">
<img src="img/presse-boys-dont-cry-2020.jpg" style="width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;">PRÉSENT.E #13 - BOYS DON'T CRY</h3>
                        <small style="color: #666;">Par Camille Bardin - 03/07/2020</small>
                        <p style="margin-top: 12px; font-size: 0.95rem; line-height: 1.6; text-align: justify; hyphens: auto;">Podcast avec Jean Claracq, Lenny Rébéré, Mathieu Roquigny et Romain Vicari. "Il ne faudrait pas pleurer, ne pas jouer à la poupée, ne jamais se montrer vulnérable, ne pas être trop féminin, ne pas avoir peur."</p>
                        <a href="https://soundcloud.com/camillebardin/jean-clarcq-lenny-rebere-mathieu-roquigny-et-romain-vicari-13" target="_blank" style="color: #0047ff; font-size: 0.9rem; display: inline-block; margin-top: 10px;">Écouter le podcast →</a>
                    </div>
                </div>

<div class="presse-item" style="display: flex; align-items: flex-start; gap: 25px; padding-bottom: 30px;">
<img src="img/presse-soleil-nord-est-2020.jpg" style="width: 270px; height: 175px; object-fit: cover; flex-shrink: 0;">
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.1rem; margin-top: 0; margin-bottom: 8px; text-transform: uppercase;">SOLEIL NORD-EST : CE QUI NOUS FAIT COMMUNS</h3>
                        <small style="color: #666;">Par Arnaud Idelon - 18/06/2020</small>
                        <p style="margin-top: 12px; font-size: 0.95rem; line-height: 1.6; text-align: justify; hyphens: auto;">Interview croisé des équipes à l'occasion du festival inter-lieux Soleil Nord Est. "La Station - Gare des Mines, DOC, le Shakirail, Zone Sensible - Ferme Urbaine de Saint-Denis, le Houloc et le Cirque Électrique ont décidé de coopérer pour produire un événement qui soit le reflet de leurs visions d'une ville réinventée."</p>
                    </div>
                </div>

            </div>
        `
    },
    newsletter: {
    title: "NEWSLETTER",
    content: `
        <form action="https://weebly.us17.list-manage.com/subscribe/post?u=e83fb1aca63e44cad455f534b&id=acb9de1311&f_id=008fc8e3f0" 
              method="post" 
              id="mc-embedded-subscribe-form" 
              name="mc-embedded-subscribe-form" 
              target="_blank"
              style="display:flex; flex-direction:column; gap:15px;">
            
            <input type="text" name="FNAME" id="mce-FNAME" placeholder="NAME" style="padding:10px; border:2px solid black; font-family: inherit;">
            
            <input type="email" name="EMAIL" id="mce-EMAIL" placeholder="EMAIL" required style="padding:10px; border:2px solid black; font-family: inherit;">
            
            <div style="position: absolute; left: -5000px;" aria-hidden="true">
                <input type="text" name="b_e83fb1aca63e44cad455f534b_acb9de1311" tabindex="-1" value="">
            </div>

            <label style="font-size: 12px; display: flex; gap: 10px; align-items: center; cursor: pointer;">
                <input type="checkbox" name="AGREE" required style="cursor: pointer;">
                <span>J'accepte de recevoir votre newsletter</span>
            </label>

            <button type="submit" name="subscribe" id="mc-embedded-subscribe" style="background:black; color:white; padding:10px; cursor:pointer; border:none; font-weight:bold;">S'ABONNER</button>
            
            <div id="newsletter-message" style="margin-top: 10px; font-size: 14px; font-weight: bold; display: none; color: black;">
                Merci ! Vous êtes inscrit.
            </div>
        </form>
    `
},
    partenaires: {
    title: "PARTENAIRES",
    content: `
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 30px;">
            <div style="display: flex; align-items: center; justify-content: center; padding: 20px; background: white; border-radius: 10px;">
                <img src="img/logo-fondation-france.avif" alt="Fondation de France" style="max-width: 100%; max-height: 80px; object-fit: contain;">
            </div>
           
            <div style="display: flex; align-items: center; justify-content: center; padding: 20px; background: white; border-radius: 10px;">
                <img src="img/logo-drac.avif" alt="DRAC Île-de-France" style="max-width: 100%; max-height: 80px; object-fit: contain;">
            </div>
            <div style="display: flex; align-items: center; justify-content: center; padding: 20px; background: white; border-radius: 10px;">
                <img src="img/logo-tram.avif" alt="TRAM" style="max-width: 100%; max-height: 80px; object-fit: contain;">
            </div>
        </div>
    `
}
};

function openInfoPopup(id) {
    const infoSource = window.kirbyInfoData || infoData;
    const data = infoSource[id];
    const target = document.getElementById("info-content-target");
    const overlay = document.getElementById("info-overlay");

    // Info-Keys für Navigation
    const infoKeys = Object.keys(infoSource);
    const currentIndex = infoKeys.indexOf(id);
    const prevId = currentIndex > 0 ? infoKeys[currentIndex - 1] : infoKeys[infoKeys.length - 1];
    const nextId = currentIndex < infoKeys.length - 1 ? infoKeys[currentIndex + 1] : infoKeys[0];

    // Äußere Navigationspfeile erstellen
    // createInfoNavArrows disabled - using HTML buttons instead

    target.innerHTML = `
        <h1 style="font-size: 3rem; margin-bottom: 20px;">${data.title}</h1>
        <hr style="border: 2px solid black; margin-bottom: 30px;">
        <div>${data.content}</div>
    `;
    overlay.classList.add("active"); document.body.style.overflow = "hidden";
}

function closeInfoOverlay() {
    document.getElementById("info-overlay").classList.remove("active"); document.body.style.overflow = "auto";
    // Äußere Pfeile entfernen
    // removeInfoNavArrows disabled - using HTML buttons instead
}

// Äußere Navigationspfeile für Info-Pop-up erstellen
function createInfoNavArrows(prevId, nextId) {
    // Zuerst alle existierenden Pfeile entfernen
    removeInfoNavArrows();
    
    // Linker Pfeil (vorherige Info)
    const prevArrow = document.createElement('div');
    prevArrow.className = 'info-nav-arrow prev';
    prevArrow.innerHTML = '←';
    prevArrow.onclick = () => openInfoPopup(prevId);
    prevArrow.title = `Vorherige Info`;
    
    // Rechter Pfeil (nächste Info)
    const nextArrow = document.createElement('div');
    nextArrow.className = 'info-nav-arrow next';
    nextArrow.innerHTML = '→';
    nextArrow.onclick = () => openInfoPopup(nextId);
    nextArrow.title = `Nächste Info`;
    
    // Pfeile zum Body hinzufügen
    document.body.appendChild(prevArrow);
    document.body.appendChild(nextArrow);
}

// Äußere Navigationspfeile für Info entfernen
function removeInfoNavArrows() {
    const existingArrows = document.querySelectorAll('.info-nav-arrow');
    existingArrows.forEach(arrow => arrow.remove());
}

// Info Popup - Click Handlers and Keyboard Navigation
document.addEventListener("DOMContentLoaded", () => {
    // Close button click handler
    const closeBtn = document.querySelector('.info-close-button');
    if (closeBtn) {
        closeBtn.addEventListener('click', closeInfoOverlay);
    }
    
    // Prev/Next button click handlers
    const prevBtn = document.querySelector('.info-prev');
    const nextBtn = document.querySelector('.info-next');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            const infoSource = window.kirbyInfoData || infoData;
            const infoKeys = Object.keys(infoSource);
            const currentTarget = document.querySelector("#info-content-target h1");
            if (currentTarget) {
                const currentTitle = currentTarget.textContent;
                let currentIndex = -1;
                for (let i = 0; i < infoKeys.length; i++) {
                    if (infoSource[infoKeys[i]].title === currentTitle) {
                        currentIndex = i;
                        break;
                    }
                }
                if (currentIndex > 0) {
                    openInfoPopup(infoKeys[currentIndex - 1]);
                } else {
                    openInfoPopup(infoKeys[infoKeys.length - 1]);
                }
            }
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            const infoSource = window.kirbyInfoData || infoData;
            const infoKeys = Object.keys(infoSource);
            const currentTarget = document.querySelector("#info-content-target h1");
            if (currentTarget) {
                const currentTitle = currentTarget.textContent;
                let currentIndex = -1;
                for (let i = 0; i < infoKeys.length; i++) {
                    if (infoSource[infoKeys[i]].title === currentTitle) {
                        currentIndex = i;
                        break;
                    }
                }
                if (currentIndex < infoKeys.length - 1) {
                    openInfoPopup(infoKeys[currentIndex + 1]);
                } else {
                    openInfoPopup(infoKeys[0]);
                }
            }
        });
    }
    
    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        const overlay = document.getElementById('info-overlay');
        if (!overlay.classList.contains('active')) return;
        
        if (e.key === 'Escape') {
            closeInfoOverlay();
        }
        if (e.key === 'ArrowLeft') {
            document.querySelector('.info-prev')?.click();
        }
        if (e.key === 'ArrowRight') {
            document.querySelector('.info-next')?.click();
        }
    });
    
    // Click on overlay background to close
    const infoOverlay = document.getElementById('info-overlay');
    infoOverlay.addEventListener('click', (e) => {
        if (!infoOverlay.contains(e.target) || e.target === infoOverlay) {
            closeInfoOverlay();
        }
    });
});
