-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2026 at 12:29 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(50) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `title`, `description`) VALUES
(3, 'Travel', 'This is the description for Travel.'),
(6, 'Uncategorized', 'this is for uncategorized category.'),
(7, 'Food', 'This is for food'),
(8, 'Life Style', 'thi is for life style.');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) UNSIGNED NOT NULL,
  `post_id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `comment` text NOT NULL,
  `date_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `user_id`, `comment`, `date_time`) VALUES
(1, 24, 6, 'asdfgasdgdga', '2025-07-12 06:41:15'),
(2, 24, 6, 'dasfdsf', '2025-07-12 06:44:43'),
(3, 24, 6, 'hi how are you.', '2025-07-12 06:47:37'),
(4, 24, 6, 'THis is grate', '2025-07-12 06:51:11'),
(5, 24, 6, 'How this is grate.', '2025-07-12 06:51:55'),
(6, 24, 20, 'how are you??', '2025-07-12 06:57:00'),
(7, 24, 22, 'hi', '2025-07-12 08:10:55'),
(8, 23, 20, 'this is greet post.', '2025-07-16 02:10:14'),
(9, 24, 21, 'This is greet.', '2025-07-18 19:35:39'),
(10, 24, 21, 'ghfhgfh', '2025-07-20 10:26:18');

-- --------------------------------------------------------

--
-- Table structure for table `earnings`
--

CREATE TABLE `earnings` (
  `id` int(11) UNSIGNED NOT NULL,
  `post_id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `earnings`
--

INSERT INTO `earnings` (`id`, `post_id`, `user_id`, `amount`) VALUES
(2, 24, 21, 3.00),
(3, 23, 21, 1.50),
(4, 20, 20, 1.50),
(5, 19, 20, 0.00),
(6, 18, 20, 1.50),
(7, 17, 20, 1.50);

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(11) UNSIGNED NOT NULL,
  `post_id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `like_count` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `post_id`, `user_id`, `like_count`) VALUES
(5, 24, 6, 0),
(7, 24, 22, 0),
(52, 23, 22, 0),
(53, 18, 6, 0),
(54, 17, 6, 0),
(57, 20, 20, 0);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `thumbnail` varchar(255) NOT NULL,
  `date_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `category_id` int(11) UNSIGNED DEFAULT NULL,
  `author_id` int(11) UNSIGNED NOT NULL,
  `is_featured` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `body`, `thumbnail`, `date_time`, `category_id`, `author_id`, `is_featured`) VALUES
(17, 'Harvesting Solutions: How Food Systems Can Unlock Progress on Climate and Biodiversity', 'his is the first part of an articles series based on based on conversations held during COP16 (Cali) and COP29 (Baku) side events by leading food system actors, who explored solutions provided by agroecology. Learn why this fall is crucial for food systems governance as world leaders and food system actors gather to discuss solutions to biodiversity loss, climate change and land degradation. \r\n\r\nProtecting biodiversity, mitigating and adapting to climate change, and ensuring universal access to healthy, sustainable food are highly interconnected challenges that can benefit from similar solutions and approaches.\r\n\r\nThe international biodiversity and climate agendas&mdash;and country-level National Biodiversity Strategies and Action Plans (NBSAPs) and Nationally Determined Contributions (NDCs)&mdash;should be better aligned. And efforts to make food systems more nature positive, including through agroecology, must be integral to each.\r\n\r\nThis was the topic of a recent event, &ldquo;Harvesting Solutions: Aligning NBSAPs and NDCs for Climate and Biodiversity Benefits,&rdquo; held on the sidelines of COP16 in Cali.\r\n\r\nThe way we produce, distribute, consume and dispose of food represents the &ldquo;number one threat to people and to nature,&rdquo; argued Joao Campari, Global Lead of WWF&rsquo;s International, Food Practice.\r\n\r\nFood systems generate US$20 trillion of social, human and environmental costs per year, dwarfing their US$9 trillion market value. According to the WWF&rsquo;s latest Living Planet report, they generate one-third of greenhouse gas emissions, are responsible for 90 percent of deforestation and  70 percent of freshwater biodiversity loss, and are the main driver behind a 86 percent decline in wildlife populations in the 50 years to 2020. And while 10 percent of people go hungry, 40 percent of all food is lost or wasted.\r\n\r\nIndustrial food systems have trapped us in a &ldquo;destructive loop,&rdquo; driving environmental degradation, biodiversity loss, and climate disasters, agreed Haseeb Bakhtary, Lead Consultant at Climate Focus. But by transitioning towards nature-positive, inclusive, well-governed food systems, we can regenerate ecosystems, reduce food loss and waste, and deliver sustainable, healthy diets for everyone.\r\n\r\nAs shown by WWF studies, a holistic approach to food systems is so far largely missing in countries&rsquo; NDCs and NBSAPs.\r\n\r\nAlthough 97 percent of the 64 countries that had submitted NBSAPs by the end of September 2024 included at least one measure related to food system transformation, food loss and issues around farmer organizations and land tenure were barely addressed, according to a new study from WWF and Climate Focus.\r\n\r\nA similar picture emerges for the NDCs, according to another recent report that analyzes 167 NDCs based on their inclusion of seven categories of innovation in agriculture and food systems. While 90 percent included at least one key word related to agriculture and food systems, only 12 percent of countries included key words related to all seven categories.\r\n\r\nWith three COPs (Climate, Biodiversity and Desertification) in one year, 2024 offers an opportunity to better align the Rio Conventions.\r\n\r\nBut to anchor progress at the multilateral level in national policymaking, agriculture ministers also need tools to help them persuade counterparts in foreign affairs and environment ministries&mdash;where NDCs are typically penned&mdash;of the importance of addressing food systems and biodiversity within climate mitigation strategies, argued Lasse Bruun, Director of Climate and Food at the UN Foundation.\r\n\r\nMoritz Fegert, Project Officer at Biovision Foundation, recommended greater intersectoral dialogue. In May 2024, an exchange Biovision hosted in Nairobi with representatives from agriculture and environment ministries from the Global South succeeded in getting siloed agri-food and biodiversity focal points to explore policy synergies as part of the revision of their respective NBSAPs.\r\n\r\nAgroecology offers a powerful pathway towards achieving biodiversity, climate, and food security goals simultaneously.\r\n\r\nReducing the use of harmful and synthetic inputs and fostering farmer-led seed systems offer good entry points for countries to introduce ecological and agroecological practices, proposed Fegert.\r\n\r\nDeveloping national agroecology strategies can also help governments gain a platform for rolling out coherent and scalable interventions that also support their biodiversity and climate action. Kenya, for example, is set to approve a National Agroecology Strategy, which includes interventions that could also be inserted in its NDC.\r\n\r\nTo help governments in this process, WWF, Biovision, the Global Alliance for the Future of Food, the Agroecology Coalition, and the Alliance of Bioversity and CIAT launched at COP16 a Guidance Tool that maps out 14 agroecological intervention areas.\r\n\r\nInadequate financial support for food system transformation is impeding efforts to scale up approaches like agroecology.\r\n\r\nBut money is available. For example, Anna Lapp&eacute;, Executive Director of the Global Alliance for the Future of Food, called for the US$7 trillion of subsidies aimed at monoculture commodity crops and harmful agri-food practices to be redirected towards nature-positive food systems and produce.\r\n\r\nAgroecology could enable governments to combine selected NBSAP and NDC goals into joint, rather than semi-duplicated, interventions, thereby generating cost savings for environment and agriculture ministries and helping persuade finance ministries to fund them, argued Fegert.\r\n\r\nWith their wealth of traditional knowledge and long history of guarding the planet, Indigenous people and local communities have much to teach about addressing the interconnected problems of climate change, biodiversity loss and food insecurity, argued Cei&ccedil;a Pitagruary, Secretary for Indigenous Environmental and Territorial Management at the Brazilian Ministry of Indigenous Peoples.\r\n\r\nThey and other local communities must be actively engaged during the drafting and implementation of NDCs and NBSAPs, with equity and human rights central to any solution.\r\n\r\nMulti-stakeholder collaboration is key to tackling interconnected challenges around climate, biodiversity and food, agreed Deissy Martinez-Baron, Regional Programme Leader for Alliance Bioversity &amp; CIAT. Success will depend on &ldquo;the partnerships that we are building today, the knowledge that we share, and the coordinated action that we take,&rdquo; she concluded.\r\n\r\nArticles like the one you just read are made possible through the generosity of Food Tank members. Can we please count on you to be part of our growing movement? Become a member today by clicking here.', '1735211237COP-Rio-Conventions-biodiversity-climate-change-NDCs.jpg', '2024-12-26 11:07:17', 7, 20, 0),
(18, 'Climate-Resilient Food Security in Canada', 'Climate Caucus&mdash;a Canadian non-profit&mdash;recently held a webinar on climate-resilient food security. The webinar was part of a series called &ldquo;Increasing Affordability Through Municipal Climate Action.&rdquo; Laura Schnurr from the Tamarack Institute, Alex Lindstone from Climate Caucus, and Justine Dainard from Guelph&rsquo;s County of Wellington spoke about Canadian municipalities&rsquo; role in climate resiliency and food access, stressing the need for partnership. \r\n\r\nIn 2024, the Agri-Food Analytics Lab predicts that average Canadian families of four will spend CAD 701.79 more on food&mdash;up from CAD 15,595.21 in 2023. The higher costs are due in part to natural disasters related to the climate crisis, like flooding and wildfires. The speakers say that advocates recognize the need for sustainable food systems, and municipal governments may be powerful in implementing change. \r\n\r\nThe webinar&rsquo;s organizers highlighted the City of Guelph&rsquo;s efforts in creating a local, circular food system. With a population of 120,000 and a passion for converting food waste into food security, the city won Canada&rsquo;s Smart Cities Challenge in 2020. \r\n\r\nThe winning project, Our Food Futures, &ldquo;ties together goals of access to affordable, nutritious food, climate action and sustainability, healthy communities, business innovation and social enterprise, and social partnerships,&rdquo; says Schnurr. One hundred and fifty organizations, such as the SEED, the Second Harvest Food Rescue App, and Community FEWD, collected food waste and distributed food. They also worked with the municipality&rsquo;s health organization to prescribe produce to patients. It was important for the project to &ldquo;bring everyone&rsquo;s perspective into the picture,&rdquo; says Dainard, who serves as the Smart Cities Project Manager in Wellington.  \r\n\r\nOur Food Futures also supported a regenerative agriculture pilot program in Alberta. Dainard explains, &ldquo;Being able to support farmers as they transition to regenerative agriculture is a part of regional security. It&rsquo;s going to make us more resistant to the shifts that are coming because of climate change.&rdquo; As the global food system strains to feed over 8 billion people amid war, pandemics, and political upheaval, local food systems will be at the forefront of the effort to feed communities. \r\n\r\nBuilding on the pilot&rsquo;s success, Wellington compiled lessons into a handbook for other municipalities. Speakers reinforced that collaborative efforts with organizations, companies, indigenous leaders, and governments throughout Canada are essential to helping communities access food amidst the climate crisis.\r\n\r\nArticles like the one you just read are made possible through the generosity of Food Tank members. Can we please count on you to be part of our growing movement? Become a member today by clicking here.Climate Caucus&mdash;a Canadian non-profit&mdash;recently held a webinar on climate-resilient food security. The webinar was part of a series called &ldquo;Increasing Affordability Through Municipal Climate Action.&rdquo; Laura Schnurr from the Tamarack Institute, Alex Lindstone from Climate Caucus, and Justine Dainard from Guelph&rsquo;s County of Wellington spoke about Canadian municipalities&rsquo; role in climate resiliency and food access, stressing the need for partnership. \r\n\r\nIn 2024, the Agri-Food Analytics Lab predicts that average Canadian families of four will spend CAD 701.79 more on food&mdash;up from CAD 15,595.21 in 2023. The higher costs are due in part to natural disasters related to the climate crisis, like flooding and wildfires. The speakers say that advocates recognize the need for sustainable food systems, and municipal governments may be powerful in implementing change. \r\n\r\nThe webinar&rsquo;s organizers highlighted the City of Guelph&rsquo;s efforts in creating a local, circular food system. With a population of 120,000 and a passion for converting food waste into food security, the city won Canada&rsquo;s Smart Cities Challenge in 2020. \r\n\r\nThe winning project, Our Food Futures, &ldquo;ties together goals of access to affordable, nutritious food, climate action and sustainability, healthy communities, business innovation and social enterprise, and social partnerships,&rdquo; says Schnurr. One hundred and fifty organizations, such as the SEED, the Second Harvest Food Rescue App, and Community FEWD, collected food waste and distributed food. They also worked with the municipality&rsquo;s health organization to prescribe produce to patients. It was important for the project to &ldquo;bring everyone&rsquo;s perspective into the picture,&rdquo; says Dainard, who serves as the Smart Cities Project Manager in Wellington.  \r\n\r\nOur Food Futures also supported a regenerative agriculture pilot program in Alberta. Dainard explains, &ldquo;Being able to support farmers as they transition to regenerative agriculture is a part of regional security. It&rsquo;s going to make us more resistant to the shifts that are coming because of climate change.&rdquo; As the global food system strains to feed over 8 billion people amid war, pandemics, and political upheaval, local food systems will be at the forefront of the effort to feed communities. \r\n\r\nBuilding on the pilot&rsquo;s success, Wellington compiled lessons into a handbook for other municipalities. Speakers reinforced that collaborative efforts with organizations, companies, indigenous leaders, and governments throughout Canada are essential to helping communities access food amidst the climate crisis.\r\n\r\nArticles like the one you just read are made possible through the generosity of Food Tank members. Can we please count on you to be part of our growing movement? Become a member today by clicking here.', '1735211292FT-@-COP27.jpg', '2024-12-26 11:08:12', 7, 20, 0),
(19, 'Dispatch from the U.N. Climate Change Conference: Thursday, Dec. 7', 'Food Tank&rsquo;s Dispatch from the U.N. Climate Change Conference is a special newsletter series running daily during COP28. To make sure it lands straight in your inbox and to be among the first to receive it, subscribe to Food Tank&rsquo;s newsletter now by clicking here.\r\n\r\nWelcome to COP28!\r\n\r\nI&rsquo;m here in Dubai, U.A.E., for the annual United Nations Climate Change Conference. COP28 formally kicked off last week, and we&rsquo;re now in the most important stretch of the conference for discussions about food and agriculture.\r\n\r\nDuring this time, the Food Tank newsletter is the place to be! I&rsquo;ll be in your inbox with reflections, news, and critical updates so you can stay on top of all things COP. Plus, of course, I&rsquo;ll share my calendar for each day&mdash;it&rsquo;s morning here in Dubai, after all&mdash;so you can join me at insightful and inspiring events from wherever you are in the world. Thanks for coming along!\r\n\r\nWe&rsquo;re continuing to share critical perspectives on Food Tank&rsquo;s website, too. I hope you&rsquo;ll read op-eds on how local food policy creates hope for the climate; why industrial ag must not be the future of the world&rsquo;s food; and what it will take to truly dive into regenerative agriculture.\r\n\r\nAt COP28, Food Tank has 30+ events across two dozen locations, featuring more than 150 luminary speakers. We&rsquo;ve done our best to include as many livestream opportunities as possible for those not on the ground in Dubai. And for those who are here, we&rsquo;ve made attending our programming extremely open and accessible. We want everyone to be part of our discussions. Your voices are critically needed!\r\n\r\nAlready, COP28 is off to an amazing start.\r\n\r\nPolicymakers, experts, scientists, advocates, farmers, young people, and passionate activists from around the world are already putting food systems front-and-center.\r\n\r\nYesterday, discussions centered on the role of youth in driving climate action in the Global South; how financial, scientific, and policy progress can enable aquaculture and blue food systems; and the need to put farmers first.\r\n\r\n&ldquo;Let us unite in our commitments to create a more robust and supportive environment for our smallholder farmers by addressing the immediate need for improved resources, access to capital, (and) risk mitigation through insurance,&rdquo; said Maness Nkhata, the President of the Farmers Union of Malawi, during a conversation at the Food Systems Pavilion.\r\n\r\nAt the Food4Climate Pavilion, we saw empowering conversations taking place around food procurement, environmental labeling, and using capital investments to drive food system transformation.\r\n\r\nWe also saw a robust discussion at the Sustainable Agriculture of the Americas Pavilion, by IICA, on the climate influence of livestock production and cattle farming. Renata Miranda, from Brazil&rsquo;s Ministry of Agriculture and Livestock, highlighted the importance of scientific data to help us understand the real relationship between cattle farming, climate, and food security.\r\n\r\nIt&rsquo;s amazing to see young people making their voices heard on a global scale, too. Jean Sebastian Pedraza Paez is the Steering Committee Chair for Young Professionals for Agricultural Development (YPARD), and at the Food and Agriculture Pavilion, he called on international institutions and governments at all levels to include young people as permanent decision-makers.\r\n\r\nWe need to draw on multi-generational knowledge, from our parents, grandparents, and Indigenous traditions. &ldquo;When you mix this with the power of science, innovation, and the power of young people, you can make a real difference,&rdquo; he said.\r\n\r\nYesterday, someone I deeply admire, Million Belay, said something that stuck with me. He&rsquo;s the General Coordinator for the Alliance for Food Sovereignty in Africa. At a United Nations Framework Convention on Climate Change event, he said that agroecology has three legs: It&rsquo;s a &ldquo;practice,&rdquo; a &ldquo;cutting-edge science,&rdquo; and a &ldquo;social movement.&rdquo;\r\n\r\nI think that&rsquo;s a great framework for thinking about a sustainable and just transition for the food system more broadly, too.\r\n\r\nFood system transformation is not one-and-done. It&rsquo;s not a switch we flip. It truly is a practice, a movement; something we work toward by bringing together science and traditional knowledge systems and on-the-ground voices&mdash;and hard work.\r\n\r\nTo know where we&rsquo;re going, we have to know where we&rsquo;ve been. A central outcome of COP28&mdash;and something that makes this conference unique&mdash;will be the Global Stocktake, which Politico called a &ldquo;report card on where the world stands&rdquo; regarding the Paris Agreement. That treaty, from 2015, called on countries to limit warming below certain targets and take meaningful action on emissions.\r\n\r\nI&rsquo;m pleased that the COP28 Presidency has been so vocal in putting food systems on the climate agenda. More than 130 world leaders signed The COP28 UAE Declaration on Sustainable Agriculture, Resilient Food Systems, and Climate Action. (More on that here.)\r\n\r\nLeading up to COP28, world leaders have discussed the importance of food systems. Now, they have to demonstrate their commitment by including the urgency of action on food and agriculture in the official Global Stocktake text.\r\n\r\nMore than 100 organizations, corporations, and institutions from around the globe have signed on to an open letter calling on world leaders not to leave food systems off the table in the final Stocktake text. Signatories to the letter include Food Tank, as well as WWF, The Nature Conservancy, Global Alliance for Improved Nutrition (GAIN), Nestl&eacute;, Unilever, Food and Land Use Coalition (FOLU), and many more. (You can read the letter here.)\r\n\r\nThere are plenty of ways you can take action, too.\r\n\r\nEvery day at the bottom of this newsletter&mdash;including today&mdash;we have a variety of news articles, key quotes, and calls to action from our friends and partners.\r\n\r\nFood Tank&rsquo;s official schedule of events kicks off tomorrow, so take a look at our agenda HERE and join us via livestream. And if you&rsquo;re in Dubai, use THIS FORM to let us know, so we can make sure you&rsquo;re invited to exclusive complimentary opportunities.\r\n\r\nWhat We&rsquo;re Thinking About and Reading as COP28 Continues:\r\n\r\n&ldquo;Global dairy companies join alliance to cut methane&rdquo; &mdash; Reuters reports that, thanks to discussions at COP28, six of the world&rsquo;s largest dairy companies will start disclosing methane emissions and drafting action plans.\r\n&ldquo;Young people&rsquo;s plea to Cop28: &lsquo;World leaders owe it to future generations&rsquo;&rdquo; &mdash; via The Guardian, advocates as young as 13 are calling out &ldquo;the hypocrisy of rich countries failing to fund climate action.&rdquo;\r\n&ldquo;Zero Draft Outcomes-Based Framework&rdquo; &mdash; a recent Regen10 report is worth reading, as it outlines the state of progress toward a more farmer-centric food system.\r\n&ldquo;After a fast start, COP28 climate talks now in murky middle of hope, roadblocks&rdquo; &mdash; from the Washington Post, a clear-eyed analysis of where negotiations stand right now on decarbonization, fossil fuels, and climate compensation.\r\n&ldquo;Malnutrition In A Warming World: How Climate Change Impacts Nutrition Security in Low- and Middle-Income Countries&rdquo; &mdash; policy recommendations from the Farm Journal Foundation provide a variety of ways to turn current food system conditions into a more secure future.\r\n&ldquo;Diving into the Deep End of Regenerative Agriculture&rdquo; &mdash; at Food Tank, Sara Farley of The Rockefeller Foundation outlines how private, public, and philanthropic actors can push regenerative agriculture &ldquo;from the shallow to the deep end.&rdquo;\r\nPowerful Quotes from COP28 Discussions:\r\n\r\n&ldquo;Climate change and malnutrition are alarmingly linked. We must center nutrition at the heart of climate action to ensure the well-being of millions [of] generations to come.&rdquo; &mdash; Sophie Healy-Thow, Youth Leader, SUN Movement Lead Group member\r\n&ldquo;Indigenous people, unlike contemporary modern agriculture, nurture and harness biological processes of nature.&rdquo; &mdash; Dhrupad Choudhury, Technical Expert, Indigenous Partnership for Agrobiodiversity and Food Sovereignty\r\n&ldquo;Farmers are pioneers of adaptation and need to be supported for spreading their climate solutions more widely.&rdquo; &mdash;Felix Sum, farmer and adaptation pioneer working with International Livestock Research Institute in Kenya\r\nArticles like the one you just read are made possible through the generosity of Food Tank members. Can we please count on you to be part of our growing movement? Become a member today by clicking here.', '1735211367Liza_Featured-Image-1.png', '2024-12-26 11:09:27', 3, 20, 0),
(20, 'Flowering Tree Permaculture Institute: Sowing Seeds of Sustainability', 'Flowering Tree Permaculture Institute (FTPI) is a Native-American women-run organization dedicated to teaching sustainable indigenous ways of living in Santa Clara Pueblo, New Mexico. The Institute provides resources that support the Pueblo people through knowledge preservation and education.\r\n\r\nRoxanne Swentzell created FTPI in 1987. Swentzell tells Food Tank that before creating FTPI, she learned about permaculture and built her own sustainable homestead. By doing this, she discovered what farming techniques worked in her area and then began sharing this knowledge.\r\n\r\n&ldquo;The name, Flowering Tree, came from the novel &ldquo;Black Elk Speaks,&rdquo; in which there is a prayer to make the tree of life bloom again,&rdquo; Swentzell explains. &ldquo;We felt that this was what we were trying to do also. Flowering Tree would be our living prayer.&rdquo;\r\n\r\nToday, FTPI offers workshops and resources to promote healthy and sustainable lifestyles and to pass on traditional knowledge. While the programs are designed for the Santa Clara Pueblo Tribe, the Institute also opens them up to other members of the community. The Institute has three seed banks, a greenhouse, ceremonial women&rsquo;s house, restored adobe, and more. It offers classes on how to lead healthy and sustainable lifestyles and facilitates seed saving and other cultural practices. These include farming and gardening, composting, animal husbandry and processing, adobe construction, mud plastering, pottery, and weaving.\r\n\r\n&ldquo;As a native-, woman-run organization that focuses on the health of the local communities, Flowering Tree has been impactful around areas of home, food security, teaching youth, and empowering women of color,&rdquo; Swentzell tells Food Tank. She explains that there is a limited understanding of the sustainable life-ways of Native American knowledge but that there is also a growing interest in the subject.\r\n\r\n&ldquo;Indigenous knowledge is needed more than ever to find balance and meaning in these challenging times,&rdquo; Swentzell says.\r\n\r\nOne important indigenous practice is seed saving which, according to the First Nations Development Institute (FNDI), has been historically necessary to preserve seeds critical to indigenous culture and food systems. According to the FNDI, many indigenous communities have developed ways to save seeds for hundreds of years.\r\n\r\nAt FTPI, Swentzell says the seed banks are an important resource for the health of the planet. The Institute has facilitated seed saving and sharing for decades. By saving seeds, she tells Food Tank people can ensure that these seeds continue to exist and increase biodiversity.\r\n\r\n&ldquo;Industrial farming has shrunk and depleted so much of the food diversity and stability of ecosystems that we are in grave danger of having it all collapse,&rdquo; Swentzell says. &ldquo;Instead of our food systems being in millions of hands caring for crops they love, it&rsquo;s in a few mega corporations that don&rsquo;t care about individuals but only about making money.&rdquo;\r\n\r\nAccording to the U.S. Department of Agriculture Economic Research Service, four companies control the majority of crop seed sales in the U.S. Two of these companies provided more than half of the United States retail sales of corn, soybean, and cotton seeds from 2018-2020.\r\n\r\nSwentzell believes heirloom seeds can serve as &ldquo;helpers&rdquo; for a biodiverse healthy future and saving them does not necessarily take a lot of effort. By saving and sharing seeds, she believes, people also develop community and a shared appreciation for the planet.\r\n\r\n&ldquo;If we all saved seeds of one variety of plant we loved, there would be so many cool diverse plants being nurtured because of all our unique tastes,&rdquo; Swentzell tells Food Tank.\r\n\r\nFor the Pueblo people, Swentzell says their tribes have survived because the community continued passing on of knowledge. She tells Food Tank that FTPI is working to preserve this knowledge and that doing so could provide an alternative and more sustainable way of life.\r\n\r\n&ldquo;It is so important for us to understand our traditional tribal ways in order to continue as Pueblo people,&rdquo; Swentzell tells Food Tank. &ldquo;It&rsquo;s something we love and as a diverse culture within the USA, it seems vital that there be different views on how to live that might be better than the mainstream cultures that are proving to be self-destructive.&rdquo;\r\n\r\nArticles like the one you just read are made possible through the generosity of Food Tank members. Can we please count on you to be part of our growing movement? Become a member today by clicking here.\r\n\r\nPhoto courtesy of Shelley Pauls, Unsplash', '1735211428Indigenous_Knowledge_preservation_flowering_tree_permaculture_institute.png', '2024-12-26 11:10:28', 7, 20, 0),
(23, 'How to Downsize Your Lifestyle (and Why You Should)', 'Too many of us have gradually gotten used to a lifestyle that exceeds our spending power. This is a phenomenon known as lifestyle creep, and if you haven&rsquo;t yet experienced it, you likely will in the future. There are many reasons why lifestyle creep develops, but regardless of how it starts, it&rsquo;s completely on you to find ways to reverse it.\r\n\r\nWhy Is Lifestyle Creep a Bad Thing?\r\n\r\nLifestyle creep typically sets in for a combination of reasons. Gradually, things you considered a luxury will come to be basic expectations; for example, you might go out to eat twice a week as a splurge, but soon, it will become a staple of your life, and anything less would be considered a sacrifice. You might also increase your spending as your income increases, or to keep up with your friends or neighbors; for example, you might be motivated to buy a newer, better car because your neighbor has one.\r\n\r\nWhy is this a bad thing?\r\n\r\nOne of the golden rules of personal finance is that you should always live below your means; in other words, you should spend less money than you make. This allows you to capitalize on a leftover amount, which you can save as part of an emergency fund and/or invest. If you do this consistently, and if the gap between your earnings and expenses is big enough, you could easily accumulate enough wealth to retire&mdash;and probably well before your expected retirement age.\r\n\r\nSo what steps can you take to downsize your lifestyle now?\r\n\r\nSell Your House and Move Somewhere Else\r\n\r\nFirst, think about your home. Your housing expenses are likely the biggest part of your regular budget, so any savings here can be substantial. Your choice in neighborhood can also have an impact on secondary expenses, including property taxes, utilities, and more.\r\n\r\nGenerally speaking, most people can live comfortably in a smaller, lower-quality place than where they currently live. Consider this hypothetical scenario; if you&rsquo;re currently making a $1,500 mortgage payment, with $400 in utilities each month, you can probably move to a place that offers a $1,000 mortgage payment with $250 in utilities each month, resulting in $650 in savings. That $650 in savings accumulates to $7,800 per year. If you invest that money, and see a modest 7 percent return on your investment annually, within 10 years, you&rsquo;ll have more than $123,000.\r\n\r\nThe trick is to get started quickly, so you can start accruing that extra money sooner. One of the best ways to do this is to sell your home as is, all in cash; with the proceeds, you should be able to put a down payment on another, less expensive property, and start making lower monthly payments.\r\n\r\nRethink Your Transportation\r\n\r\nYour next biggest expense item is likely transportation. If you&rsquo;re like most Americans, you own a car, and it&rsquo;s probably pretty nice. High-end cars look good and are comfortable to drive, but they&rsquo;re also ridiculously expensive&mdash;especially when you consider high insurance costs, repair costs, and fuel. You&rsquo;re much better off driving something smaller and more economical.\r\n\r\nOf course, if you&rsquo;re willing to make a bigger downgrade, you might consider abandoning your personal vehicles altogether. Instead of driving a car, you could take public transportation, or ride a bike to where you need to be.', '17365285911800x860_magazine-lifestyle.jpg', '2025-01-10 17:03:11', 3, 21, 0),
(24, 'Spring Cleaning Tips&hellip; A Whole Season Early!', 'Feeling the itch to begin your spring cleaning sooner rather than later? The good news is that you don&rsquo;t need the snow to melt to feel motivated to declutter and deep clean your home.\r\n\r\n', '1736528657050119-spring-clean.jpg', '2025-01-10 17:04:17', 3, 21, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `username`, `email`, `password`, `avatar`, `is_admin`) VALUES
(6, 'admin', 'admin', 'admin', 'admin@gmail.com', '$2y$10$78otr2S.DLDOKFe30fQ8bOBc9mKMVW62/gfgQwZEtHSJ7BNhtjv2G', '1733478537avatar2.jpg', 1),
(19, 'Habib ', 'Rahman ', 'habib', 'habib@g.com', '$2y$10$8VR4JU3RbIzG8XLvfld8kOzJ/T69SvkxoidAM5uQxFcptMMeA.lDa', '1734332496avatar11.jpg', 1),
(20, 'AL', 'Antor', 'antor', 'antor', '$2y$10$UqnQafLCrYkoeron.S46I.Eusy8/HsfGFqQhUpifoohrIXzXR8G2S', '1734852596WhatsApp Image 2024-12-22 at 13.28.56_107bfe6a.jpg', 1),
(21, 'Sharmin    ', 'Khatun    ', 'sharmin', 'sharmin', '$2y$10$Rqub0IEepMlwAldwveGtmu2/AFuSdXSNBmGFJbrGzGxCQXWE8ffY.', '1734853442avatar16.jpg', 0),
(22, 'shawon ', 'Vaia ', 'shawon', 'abc@gmail.com', '$2y$10$55e/WzWevhAQunCThZmsV.wT5Kzz97Q3GYASaexPBga8VamFEvvbS', '1737383841COP-Rio-Conventions-biodiversity-climate-change-NDCs.jpg', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `fk_comments_users` (`user_id`);

--
-- Indexes for table `earnings`
--
ALTER TABLE `earnings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_earnings_users` (`user_id`),
  ADD KEY `fk_earnings_post` (`post_id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_likes_post` (`post_id`),
  ADD KEY `fk_likes_user` (`user_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_blog_category` (`category_id`),
  ADD KEY `FK_blog_author` (`author_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `earnings`
--
ALTER TABLE `earnings`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_comments_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `earnings`
--
ALTER TABLE `earnings`
  ADD CONSTRAINT `fk_earnings_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_earnings_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `fk_likes_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_likes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `FK_blog_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_blog_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
