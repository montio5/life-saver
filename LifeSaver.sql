-- phpMyAdmin SQL Dump
-- version 4.9.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 19, 2021 at 07:08 PM
-- Server version: 5.7.20-log
-- PHP Version: 7.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lifesaver`
--

-- --------------------------------------------------------

--
-- Table structure for table `animal`
--

DROP TABLE IF EXISTS `animal`;
CREATE TABLE IF NOT EXISTS `animal` (
  `AnimalID` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(256) COLLATE utf8_persian_ci DEFAULT NULL,
  `latinName` varchar(256) COLLATE utf8_persian_ci DEFAULT NULL,
  PRIMARY KEY (`AnimalID`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `animal`
--

INSERT INTO `animal` (`AnimalID`, `name`, `latinName`) VALUES
(45, 'کبری سیاه', 'snake'),
(46, '  مار دمنده', 'Bitis arietans'),
(47, 'مار زهرافکن', 'Bitis gabonica'),
(48, 'عقرب غیرحفار آندرکتونوس کراسیکودا', 'fat-tailed scorpion');

-- --------------------------------------------------------

--
-- Table structure for table `animaldetail`
--

DROP TABLE IF EXISTS `animaldetail`;
CREATE TABLE IF NOT EXISTS `animaldetail` (
  `DetailID` int(11) NOT NULL AUTO_INCREMENT,
  `AnimalID` int(11) NOT NULL,
  `header` varchar(256) COLLATE utf8_persian_ci DEFAULT NULL,
  `text` text COLLATE utf8_persian_ci,
  PRIMARY KEY (`DetailID`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `animaldetail`
--

INSERT INTO `animaldetail` (`DetailID`, `AnimalID`, `header`, `text`) VALUES
(26, 45, 'ملکه مار ها', ' سر و گردن مشخص ، چشم كوچك و مردمك آن گرد ، فاقد پولك گونه اي ، داراي يك پولك جلو چشمي روي سومين پولك لب بالايي ، داراي يك پولك زير چشمي و دو پولك عقب چشمي ، پولكهاي گيجگاهي 3+2 عدد ، لب بالا داراي 7 پولك و لب پائين 9 پولك (سومين و چهارمين پولك لب بالا متصل به چشم) ،‌ پولكهاي پشتي در قسمت قدامي صاف و در قسمت خلفي تيغه دار و در 23 رديف ف پولكهاي سطح زيرين دم در قسمت قدامي در يك رديف و در قسمت خلفي آن در دو رديف ، پولكهاي سطح شكمي 180 تا 197 و سطح زيرين دم 41 تا 45 عدد ، پولك مخرجي منقسم . رنگ بدن در سطح پشتي قهوه اي تيره و سياه رنگ يكنواخت ، سطح شكمي قهوه اي تيره متمايل به سياه .\r\nحداكثر طول 117 سانتيمتر ، دم 17 سانتيمتر .\r\nتغذيه از مارمولكها ، پرندگان كوچك ،‌موشها .'),
(27, 46, 'مار افریقایی', '  مار دمنده یا افعی آفریقایی (Bitis arietans) مرگبارترین مار آفریقا محسوب می‌شود چرا که باعث بیشترین میزان مرگ و میر انسان‌ها می‌شود. دلیل این موضوع عوامل مختلفی مانند تعداد زیاد این مار، وجود آن در مناطق پرجمعیت و طبیعت نسبتاً تهاجمی این مار است. طول متوسط این مار در حدود 1 متر است. بدنش پوشش سختی دارد قطر بدنش زیاد بوده و پوزه تیزی دارد. در سرتاسر آفریقای سیاه یافت می‌شود و رنگشان بسته به زیستگاهشان متفاوت است'),
(28, 47, '', 'مار زهرافکن (Bitis gabonica) دارای دندان‌های نیشی به طول 5 سانتی متر است که بزرگ‌ترین دندان نیش بین تمام مارهای سمی است. این مار بالاترین میزان زهر را دارد و سنگین وزن‌ترین مار در خانواده افعی‌ها است. مار زهرافکن بالغ معمولاً 1.5 متر طول دارد و وزن آن در حدود 11.3 کیلوگرم است. سر بزرگ مثلثی شکلی دارد و در مناطق جنگلی در سراسر غرب، مرکز و بخش‌هایی از شرق آفریقا یافت می‌شود.'),
(29, 48, '«مشخصات و وزن عقرب غیرحفار آندرکتونوس کراسیکودا»', 'عقرب دم پهن گونه ای از کژدم ها با اندازه ای حدودا ۵۰ میلیمتر است. رنگ آن قهوه ای تیره و برخی مواقع سیاه بوده، موهای کوتاه تیره رنگی در قسمت های شکمی و چنگال های بزرگ بسیار پر قدرتی را دارا می باشد. پراکندگی آن بیشتر در بیابان ها، مناطق خشک و نیمه خشک و … نظیر استان های جنوبی کنار خلیج فارس، خوزستان، ایلام، کردستان، کرمانشاه و خراسان است.\r\n\r\n\r\nعقرب اندروکتونوس کراسیکودا در اندازه متوسط با دم صاف و تخت دارای اندازه ۵۰ میلیمتر است. بدن به رنگ قهوه ای تیره و در مواردی سیاه رنگ است. دارای لبه های دندانه دندانه در بیشتر قسمتهای پشت شکم و موهای کوتاه تیره رنگ متعدد در قسمتهای مختلف شکمی و سایر اندام. دارای چنگال های بزرگ که در قسمت های ابتدایی بسیار پر قدرت است. به طور کلی ظاهری خشن و خوف آور دارند');

-- --------------------------------------------------------

--
-- Table structure for table `article`
--

DROP TABLE IF EXISTS `article`;
CREATE TABLE IF NOT EXISTS `article` (
  `ArticleID` int(11) NOT NULL AUTO_INCREMENT,
  `header` varchar(256) COLLATE utf8_persian_ci DEFAULT NULL,
  `text` text COLLATE utf8_persian_ci,
  `isPublished` int(11) NOT NULL DEFAULT '0',
  `UserID` int(11) NOT NULL,
  `viewed` int(11) NOT NULL DEFAULT '0',
  `Date` date NOT NULL,
  PRIMARY KEY (`ArticleID`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `article`
--

INSERT INTO `article` (`ArticleID`, `header`, `text`, `isPublished`, `UserID`, `viewed`, `Date`) VALUES
(1, '70 درصد عقرب گزیدگی ها در خوزستان', ' به گفته زارع 70 درصد عقرب گزیدگی ها در استان خوزستان و مابقی در سایر استانهای کشور اتفاق می افتد.\r\n\r\nزارع با اشاره به اینکه در فصل گرما خطرات مار و عقرب گزیدگی بیشتر می شود، تاکید کرد: لازم است مردم آگاهی‌های لازم را درباره زهر مار و عقرب بدانند و در مواقع نیش‌زدگی نکات ایمنی را رعایت کنند.\r\n\r\nزارع در ادامه با بیان اینکه از لحاظ مکانیسم عمل زهر دو نوع خانواده مار در ایران است، افزود: زهر افعی‌ها بر روی سیستم خون تاثیر می‌گذارد و با ایجاد ناهنجاری‌های انعقاد خون سبب تشدید خونریزی در فرد مصدوم می‌شود. خانواده دوم از نیش مارهای سمی مارهای کبری هستند.\r\n\r\nبه گفته وی زهر این مارها نیز با تاثیر گذاشتن و فلج کردن عضلات تنفسی سبب خفگی در مصدوم شده و مرگ فرد را ایجاد می‌کنند.\r\n\r\nاین مسئول افزود: گزش عقربها نیز در دو خانواده تقسیم می‌شود که دسته اول از خانواده بوتی‌ده هستند و  بیشتر جمعیت عقرب‌های ایران را تشکیل می‌دهند.\r\n\r\nوی تصریح کرد: سم این نوع عقرب‌ها معمولاً دارای توکسین‌هایی است که روی اعصاب تاثیر می‌گذارد و از طریق ترشح  هورمون‌هایی مانند آدرنالین سبب ناهنجاری‌هایی در بدن فرد مصدوم می‌شود که از خصوصیات این عقرب‌زدگی‌ها درد شدید است.\r\n\r\n زارع ادامه داد: دسته دوم عقرب ها در ایران از خانواده \"اسکار پیونیده\" هستند و بیشتر از طریق اثرگذاری مستقیم بر روی سلول‌های بدن و به ویژه خون، ناهنجاری‌هایی را بر روی فرد مصدوم به جای می‌گذارد.\r\n\r\nاین عضو هیئت علمی موسسه رازی نداشتن درد و بروز خون در ادرار بعد از گزش را خصوصیت این نوع عقرب‌زدگی‌ها عنوان کرد.', 1, 2, 4, '2021-08-07'),
(31, 'مشخصات عقرب گاردیم (گادیم) خوزستان', 'به دلیل شباهت ظاهری هر ۶ زیر گونه در ایران عامه مردم کلیه زیرگونه ها را با زیرگونه عقرب گاردیوم اشتباه میگیرند و تمامی زیرگونه ها را به نام گاردیوم می شناسند .در حالی که عقرب گاردیوم تنها یکی از ۶ زیرگونه شناخنه شده در ایران است. گزش عقرب گاردیوم در مناطق جنوبی بسیار شایع و شناخته شده است و هر ساله افراد بسیاری از گزش عقرب گاردیوم مصدوم شده اند. در زیرگونه همی اسکرپیوس لپتروس یا گاردیوم اندازه جسه ی بدن در عقرب بالغ بین ۵۰ تا ۸۵ میلیمتر گزارش و دیده شده است.عقرب گاردیوم بدن بسیار تخت و باریکی دارد و معمولا به رنگ های زرد یا زرد متمایل به قهوه ای می باشد، و یک نوار طولی تیره رنگ بر روی قسمت شکمی عقرب گاردیوم قابل مشاهده است. طول دم عقرب گاردیوم معمولا از سایر عقربها بلندتر است و عقرب گاردیوم بیشتر از مناطق شرجی، مرطوب و گرم آسیا و خاورمیانه گزارش شده است. ', 1, 10, 2, '2021-08-19'),
(36, 'عقرب همیسکورپیوس لپتوروس', 'دکتر اعظم تویسرکانی تصریح کرد: یکی از خطرناک ترین و کشنده ترین عقرب های ایران و جهان به نام \"همیسکورپیوس لپتوروس\" است که در خوزستان به \"گادیم\" معروف و بومی  استان خوزستان است.از آنجایی که درد ناشی از گزش کژدم گادیوم کم  و ناچیز است، و بسیاری از افراد زمانی به مراکز درمانی مراجعه می کنند که سم  عقرب گادیوم بر شخص آسیب دیده اثر کرده  است و برای درمان شخص آسیب دیده بسیار دیر شده است. کارشناس دفتر تحقیق و توسعه معاونت غذا و داروی دانشگاه علوم پزشکی اهواز خاطرنشان کرد: وضعیت کسی که دچار عقرب گزیدگی شده نباید بی اهمیت تلقی شود ، چون جان بیمار در خطر است و اهمال کاری  در این مورد باعث مرگ  شخص عقرب گزیده شده می شود.', 1, 10, 1, '2021-08-19'),
(37, 'عقرب گزیدگی در ایران', '.( ٢٨درصد) از موارد عقرب گزیدگی در استان خوزستان و اولین عامل گزش انسان بوده است ( ٢١ ) و تقریباً همین سهم از گزش‌های کاشان (% ٣٠ ) را نیز دارد مرگ و میر ناشی از گزش این جانور بیشتر در کودکان مشاهده شده است اما در مردان بالغ و نظامی که در خوزستان خدمت نموده‌اند، نیش این عقرب  مزاحم حتی بدون استفاده از پادزهر نیز درمان شده است.این کژدم پراکندگی وسیع در کشور داشته و از نواحی شمال کشور تا استان‌های جنوبی خلیج فارس و تمام استان‌های غرب کشور، کرمان ، بوشهر، سمنان و خوزستان ) اهواز، امیدیه ، بستان ،سوسنگرد، ماهشهر، خرمشهر، آبادان (،ا یلام ) دهلران ، مهران ،ا یوان (،آذربایجان غربی) چالدران ، خوی، ماکو، اشنویه ، ارومیه(، کردستان ) مریوان (، خراسان بزرگ ) تایباد، خواف ، قائن ، بیرجند، نهبندان (،کرمانشاه ) جوانرود، سر پل ذهاب ، قصر شیرین (، کرمان ) بافت ، بردسیر، بم ، جیرفت ، راور، رفسنجان ، زرند، سیرجان ، شهربابک ،عنبرآباد، کرمان ، کهنوج ، منوجان صیدشده ا ست نقشه شماره یک پراکندگی این عقرب را در کشور نشان می‌دهد .', 1, 10, 1, '2021-08-19'),
(38, 'چه طوری ادمین جوووووووون', 'منو چاپ کن برم', 0, 31, 0, '2021-08-19'),
(39, 'من را چاپ کن', 'یه متن خوب', 0, 31, 0, '2021-08-19');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
CREATE TABLE IF NOT EXISTS `category` (
  `CatID` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(256) COLLATE utf8_persian_ci NOT NULL,
  PRIMARY KEY (`CatID`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`CatID`, `name`) VALUES
(1, 'Cure'),
(2, 'Animal'),
(3, 'Article');

-- --------------------------------------------------------

--
-- Table structure for table `cure`
--

DROP TABLE IF EXISTS `cure`;
CREATE TABLE IF NOT EXISTS `cure` (
  `CureID` int(11) NOT NULL AUTO_INCREMENT,
  `AnimalID` int(11) NOT NULL,
  `header` varchar(256) COLLATE utf8_persian_ci DEFAULT NULL,
  `text` text COLLATE utf8_persian_ci,
  PRIMARY KEY (`CureID`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `cure`
--

INSERT INTO `cure` (`CureID`, `AnimalID`, `header`, `text`) VALUES
(25, 45, 'آرامش خود را حفظ کنید', ''),
(26, 46, 'آرامش خود را حفظ کنید', 'نفس آرام بکشید');

-- --------------------------------------------------------

--
-- Table structure for table `image`
--

DROP TABLE IF EXISTS `image`;
CREATE TABLE IF NOT EXISTS `image` (
  `ImageID` int(11) NOT NULL AUTO_INCREMENT,
  `address` text COLLATE utf8_persian_ci NOT NULL,
  `CatID` int(11) NOT NULL,
  `AnimalID` int(11) DEFAULT NULL,
  `ArticleID` int(11) DEFAULT NULL,
  PRIMARY KEY (`ImageID`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `image`
--

INSERT INTO `image` (`ImageID`, `address`, `CatID`, `AnimalID`, `ArticleID`) VALUES
(33, 'کبری.jpeg', 2, 45, NULL),
(34, 'دمنده.jpg', 2, 46, NULL),
(35, 'زهرافکن.jpg', 2, 47, NULL),
(36, '1.png', 3, NULL, 3),
(38, 'black.jpg', 3, NULL, 36),
(39, 'پهن(3).jpg', 2, 48, NULL),
(40, 'نقشه.png', 3, NULL, 37),
(41, '1.jpg', 3, NULL, 39);

-- --------------------------------------------------------

--
-- Table structure for table `location`
--

DROP TABLE IF EXISTS `location`;
CREATE TABLE IF NOT EXISTS `location` (
  `LocationID` int(11) NOT NULL AUTO_INCREMENT,
  `X` double DEFAULT NULL,
  `Y` double DEFAULT NULL,
  `AnimalID` int(11) NOT NULL,
  `state` varchar(256) COLLATE utf8_persian_ci DEFAULT NULL,
  PRIMARY KEY (`LocationID`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `location`
--

INSERT INTO `location` (`LocationID`, `X`, `Y`, `AnimalID`, `state`) VALUES
(10, NULL, NULL, 45, ' خوزستان ، فارس ، كرمانشاهان ، بوشهر .'),
(11, NULL, NULL, 46, 'آفریقا'),
(12, NULL, NULL, 47, 'آفریقا'),
(13, NULL, NULL, 48, 'خوزستان ، ایلام، کردستان، کرمانشاه و خراسان');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `UserID` int(11) NOT NULL AUTO_INCREMENT,
  `IsAdmin` int(11) NOT NULL DEFAULT '0',
  `name` varchar(256) COLLATE utf8_persian_ci NOT NULL,
  `username` varchar(256) COLLATE utf8_persian_ci NOT NULL,
  `password` varchar(256) COLLATE utf8_persian_ci NOT NULL,
  `email` varchar(256) COLLATE utf8_persian_ci NOT NULL,
  PRIMARY KEY (`UserID`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UserID`, `IsAdmin`, `name`, `username`, `password`, `email`) VALUES
(27, 1, 'admin', 'admin', 'admin', 'Admin@gmail.com'),
(28, 0, 'a', 'a', 'a', 'a@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `video`
--

DROP TABLE IF EXISTS `video`;
CREATE TABLE IF NOT EXISTS `video` (
  `VideoID` int(11) NOT NULL AUTO_INCREMENT,
  `address` text COLLATE utf8_persian_ci NOT NULL,
  `CatID` int(11) NOT NULL,
  `AnimalID` int(11) DEFAULT NULL,
  `ArticleID` int(11) DEFAULT NULL,
  PRIMARY KEY (`VideoID`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_persian_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
