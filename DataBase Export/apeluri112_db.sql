-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 19, 2026 at 10:20 PM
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
-- Database: `apeluri112_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `apeluri`
--

DROP TABLE IF EXISTS `apeluri`;
CREATE TABLE `apeluri` (
  `IdApel` int(10) NOT NULL,
  `IdOperator` int(10) DEFAULT NULL,
  `IdDispecer` int(10) DEFAULT NULL,
  `NumeApelant` varchar(50) DEFAULT NULL,
  `PrenumeApelant` varchar(50) DEFAULT NULL,
  `NrTelefon` varchar(15) DEFAULT NULL,
  `Strada` varchar(100) DEFAULT NULL,
  `Numar` varchar(10) DEFAULT NULL,
  `Oras` varchar(50) DEFAULT NULL,
  `Judet` varchar(50) DEFAULT NULL,
  `NumarVictime` int(11) DEFAULT NULL,
  `OraApel` datetime DEFAULT NULL,
  `DescriereApel` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `apeluri`
--

INSERT INTO `apeluri` (`IdApel`, `IdOperator`, `IdDispecer`, `NumeApelant`, `PrenumeApelant`, `NrTelefon`, `Strada`, `Numar`, `Oras`, `Judet`, `NumarVictime`, `OraApel`, `DescriereApel`) VALUES
(1, 1, 3, 'Popa', 'Ilie', '0728000001', 'Aleea Florilor', '12', 'Bucuresti', 'Ilfov', 2, '2025-01-01 10:15:00', 'Accident rutier'),
(2, 1, 3, 'Stan', 'Mihai', '0728000002', 'Strada Lalelelor', '5', 'Pitesti', 'Arges', 0, '2025-01-02 08:30:00', 'Inundație în apartament'),
(3, 2, 4, 'Tudor', 'Cristina', '0728000003', 'Bd. Libertatii', '40', 'Brasov', 'Brasov', 1, '2025-01-03 17:45:00', 'Persoană inconștientă'),
(4, 2, 4, 'Maftei', 'Daniel', '0728000004', 'Strada Morii', '3', 'Cluj', 'Cluj', 3, '2025-01-04 22:10:00', 'Incendiu într-o casă'),
(5, 2, 4, 'Oancea', 'Ioana', '0728000005', 'Str. Nordului', '18', 'Iasi', 'Iasi', 1, '2025-01-05 06:50:00', 'Scandal violent'),
(8, 1, 3, 'Sarah', NULL, '0786254634', NULL, NULL, 'Pitesti', NULL, NULL, '2026-01-17 18:01:18', 'Incendiu'),
(12, 1, 3, 'Alin', NULL, '0798243647', NULL, NULL, 'Ploiesti', NULL, NULL, '2026-01-17 19:44:40', 'Accident rutier');

-- --------------------------------------------------------

--
-- Table structure for table `dispeceri`
--

DROP TABLE IF EXISTS `dispeceri`;
CREATE TABLE `dispeceri` (
  `IdDispecer` int(11) NOT NULL,
  `Nume` varchar(50) DEFAULT NULL,
  `Prenume` varchar(50) DEFAULT NULL,
  `CNP` varchar(13) DEFAULT NULL,
  `Telefon` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dispeceri`
--

INSERT INTO `dispeceri` (`IdDispecer`, `Nume`, `Prenume`, `CNP`, `Telefon`) VALUES
(1, 'Ionescu', 'Maria', '2980101123456', '0720111222'),
(2, 'Popescu', 'Alexandru', '1950505123456', '0722333444'),
(3, 'Dumitru', 'Elena', '2000308123456', '0733444555'),
(4, 'Georgescu', 'Radu', '1970211123456', '0744555666'),
(5, 'Marin', 'Ana', '2990401123456', '0755666777');

-- --------------------------------------------------------

--
-- Table structure for table `echipe`
--

DROP TABLE IF EXISTS `echipe`;
CREATE TABLE `echipe` (
  `IdEchipa` int(11) NOT NULL,
  `Denumire` varchar(100) DEFAULT NULL,
  `Serviciu` varchar(100) DEFAULT NULL,
  `Locatie` varchar(100) DEFAULT NULL,
  `Descriere` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `echipe`
--

INSERT INTO `echipe` (`IdEchipa`, `Denumire`, `Serviciu`, `Locatie`, `Descriere`) VALUES
(1, 'Echipa Pompieri 1', 'Pompieri', 'Unitatea 15', 'Autospeciala 501'),
(2, 'Echipa Ambulanta 2', 'Ambulanță', 'SMURD Central', 'Echipaj tip B'),
(3, 'Echipa Politie 3', 'Politie', 'Sectia 4', 'Patrulă mobilă'),
(4, 'Echipa Salvamont', 'Salvamont', 'Baza Postavarul', 'Intervenție montană'),
(5, 'Echipa Jandarmerie', 'Jandarmerie', 'Gruparea Mobilă', 'Intervenții speciale');

-- --------------------------------------------------------

--
-- Table structure for table `interventii`
--

DROP TABLE IF EXISTS `interventii`;
CREATE TABLE `interventii` (
  `IdInterventie` int(10) NOT NULL,
  `IdDispecer` int(10) DEFAULT NULL,
  `IdApel` int(10) DEFAULT NULL,
  `Rezultat` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `interventii`
--

INSERT INTO `interventii` (`IdInterventie`, `IdDispecer`, `IdApel`, `Rezultat`) VALUES
(1, 3, 1, 'Victime transportate la spital'),
(2, 3, 2, 'Inundația stopată'),
(3, 4, 3, 'Pacient stabilizat'),
(4, 4, 4, 'Incendiul stins'),
(5, 4, 5, 'Agresor reținut'),
(6, 3, 8, 'Incendiu stins'),
(7, 3, 12, 'Victimă transportată la spital');

-- --------------------------------------------------------

--
-- Table structure for table `interventiiechipe`
--

DROP TABLE IF EXISTS `interventiiechipe`;
CREATE TABLE `interventiiechipe` (
  `IdInterventie` int(11) NOT NULL,
  `IdEchipa` int(11) NOT NULL,
  `OraPlecare` datetime DEFAULT NULL,
  `OraSosire` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `interventiiechipe`
--

INSERT INTO `interventiiechipe` (`IdInterventie`, `IdEchipa`, `OraPlecare`, `OraSosire`) VALUES
(1, 2, '2025-01-01 10:20:00', '2025-01-01 11:00:00'),
(2, 4, '2025-01-02 08:40:00', '2025-01-02 09:10:00'),
(3, 2, '2025-01-03 17:50:00', '2025-01-03 18:25:00'),
(4, 1, '2025-01-04 22:15:00', '2025-01-04 23:00:00'),
(5, 5, '2025-01-05 07:00:00', '2025-01-05 07:45:00'),
(6, 1, '2026-01-17 19:38:59', NULL),
(7, 2, '2026-01-17 19:48:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `membri`
--

DROP TABLE IF EXISTS `membri`;
CREATE TABLE `membri` (
  `IdMembru` int(11) NOT NULL,
  `IdEchipa` int(11) DEFAULT NULL,
  `Nume` varchar(50) DEFAULT NULL,
  `Prenume` varchar(50) DEFAULT NULL,
  `CNP` varchar(13) DEFAULT NULL,
  `Functie` varchar(50) DEFAULT NULL,
  `DescriereFunctie` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `membri`
--

INSERT INTO `membri` (`IdMembru`, `IdEchipa`, `Nume`, `Prenume`, `CNP`, `Functie`, `DescriereFunctie`) VALUES
(1, 1, 'Avram', 'Nicolae', '1960405123456', 'Șofer', 'Conduce autospeciala'),
(2, 2, 'Rusu', 'Maria', '2970602123456', 'Asistent', 'Acordă primul ajutor'),
(3, 3, 'Badea', 'Ion', '1950803123456', 'Agent', 'Intervenție la incidente'),
(4, 4, 'Serban', 'Alexandra', '2000201123456', 'Salvator', 'Operațiuni montane'),
(5, 5, 'Barbu', 'George', '1981105123456', 'Jandarm', 'Intervenții speciale'),
(6, 2, 'Alexandru', 'Cojocaru', NULL, 'Șofer', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `operatori`
--

DROP TABLE IF EXISTS `operatori`;
CREATE TABLE `operatori` (
  `IdOperator` int(11) NOT NULL,
  `Nume` varchar(50) DEFAULT NULL,
  `Prenume` varchar(50) DEFAULT NULL,
  `CNP` varchar(13) DEFAULT NULL,
  `Telefon` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `operatori`
--

INSERT INTO `operatori` (`IdOperator`, `Nume`, `Prenume`, `CNP`, `Telefon`) VALUES
(1, 'Stoica', 'Andrei', '1980202123456', '0721999888'),
(2, 'Constantin', 'Irina', '2990701123456', '0733111222'),
(3, 'Enache', 'Marius', '1960303123456', '0744222333'),
(4, 'Lazar', 'Cristina', '2000905123456', '0755333444'),
(5, 'Dobre', 'Paul', '1970607123456', '0766444555');

-- --------------------------------------------------------

--
-- Table structure for table `urgente`
--

DROP TABLE IF EXISTS `urgente`;
CREATE TABLE `urgente` (
  `IdUrgenta` int(11) NOT NULL,
  `Denumire` varchar(100) DEFAULT NULL,
  `Descriere` text DEFAULT NULL,
  `NivelPrioritate` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `urgente`
--

INSERT INTO `urgente` (`IdUrgenta`, `Denumire`, `Descriere`, `NivelPrioritate`) VALUES
(1, 'Incendiu', 'Foc într-o locuință', 5),
(2, 'Accident Rutier', 'Coliziune între două vehicule', 4),
(3, 'Agravare Stare Medicală', 'Pacient inconștient', 5),
(4, 'Inundație', 'Apartament inundat', 3),
(5, 'Violență', 'Conflict fizic în desfășurare', 4);

-- --------------------------------------------------------

--
-- Table structure for table `urgenteapeluri`
--

DROP TABLE IF EXISTS `urgenteapeluri`;
CREATE TABLE `urgenteapeluri` (
  `IdUrgenta` int(11) NOT NULL,
  `IdApel` int(11) NOT NULL,
  `Observatii` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `urgenteapeluri`
--

INSERT INTO `urgenteapeluri` (`IdUrgenta`, `IdApel`, `Observatii`) VALUES
(1, 4, 'Foc puternic'),
(2, 1, 'Două victime'),
(3, 3, 'În stop respirator'),
(4, 2, 'Apa la nivelul gleznelor'),
(5, 5, 'Conflict în desfășurare');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `userID` int(10) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `Surname` varchar(50) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Role` enum('Operator','Dispatcher','Administrator') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userID`, `Name`, `Surname`, `Email`, `Password`, `Role`) VALUES
(1, 'Oars', 'One', 'operator1@gmail.com', '$2y$10$8jJ4EK/4T7KK.KDEHGY/yOFfqXZAiylPTXZnW4XgkKwaRiBn1VO8S', 'Operator'),
(2, 'Ohm', 'Two', 'operator2@gmail.com', '$2y$10$8jJ4EK/4T7KK.KDEHGY/yOFfqXZAiylPTXZnW4XgkKwaRiBn1VO8S', 'Operator'),
(3, 'Dalton', 'One', 'dispatcher1@gmail.com', '$2y$10$8jJ4EK/4T7KK.KDEHGY/yOFfqXZAiylPTXZnW4XgkKwaRiBn1VO8S', 'Dispatcher'),
(4, 'Daz Bonez', 'Two', 'dispatcher2@gmail.com', '$2y$10$8jJ4EK/4T7KK.KDEHGY/yOFfqXZAiylPTXZnW4XgkKwaRiBn1VO8S', 'Dispatcher'),
(5, 'Atlas', '', 'administrator@gmail.com', '$2y$10$8jJ4EK/4T7KK.KDEHGY/yOFfqXZAiylPTXZnW4XgkKwaRiBn1VO8S', 'Administrator');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `apeluri`
--
ALTER TABLE `apeluri`
  ADD PRIMARY KEY (`IdApel`),
  ADD KEY `fk_id_operator` (`IdOperator`),
  ADD KEY `fk_id_dispecer` (`IdDispecer`);

--
-- Indexes for table `dispeceri`
--
ALTER TABLE `dispeceri`
  ADD PRIMARY KEY (`IdDispecer`);

--
-- Indexes for table `echipe`
--
ALTER TABLE `echipe`
  ADD PRIMARY KEY (`IdEchipa`);

--
-- Indexes for table `interventii`
--
ALTER TABLE `interventii`
  ADD PRIMARY KEY (`IdInterventie`),
  ADD UNIQUE KEY `IdApel` (`IdApel`),
  ADD KEY `interventii_ibfk_1` (`IdDispecer`);

--
-- Indexes for table `interventiiechipe`
--
ALTER TABLE `interventiiechipe`
  ADD PRIMARY KEY (`IdInterventie`,`IdEchipa`),
  ADD KEY `IdEchipa` (`IdEchipa`);

--
-- Indexes for table `membri`
--
ALTER TABLE `membri`
  ADD PRIMARY KEY (`IdMembru`),
  ADD UNIQUE KEY `CNP` (`CNP`),
  ADD KEY `IdEchipa` (`IdEchipa`);

--
-- Indexes for table `operatori`
--
ALTER TABLE `operatori`
  ADD PRIMARY KEY (`IdOperator`);

--
-- Indexes for table `urgente`
--
ALTER TABLE `urgente`
  ADD PRIMARY KEY (`IdUrgenta`);

--
-- Indexes for table `urgenteapeluri`
--
ALTER TABLE `urgenteapeluri`
  ADD PRIMARY KEY (`IdUrgenta`,`IdApel`),
  ADD KEY `IdApel` (`IdApel`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `emai_unique` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `apeluri`
--
ALTER TABLE `apeluri`
  MODIFY `IdApel` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `dispeceri`
--
ALTER TABLE `dispeceri`
  MODIFY `IdDispecer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `echipe`
--
ALTER TABLE `echipe`
  MODIFY `IdEchipa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `interventii`
--
ALTER TABLE `interventii`
  MODIFY `IdInterventie` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `membri`
--
ALTER TABLE `membri`
  MODIFY `IdMembru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `operatori`
--
ALTER TABLE `operatori`
  MODIFY `IdOperator` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `urgente`
--
ALTER TABLE `urgente`
  MODIFY `IdUrgenta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `apeluri`
--
ALTER TABLE `apeluri`
  ADD CONSTRAINT `fk_id_dispecer` FOREIGN KEY (`IdDispecer`) REFERENCES `users` (`userID`),
  ADD CONSTRAINT `fk_id_operator` FOREIGN KEY (`IdOperator`) REFERENCES `users` (`userID`);

--
-- Constraints for table `interventii`
--
ALTER TABLE `interventii`
  ADD CONSTRAINT `interventii_ibfk_1` FOREIGN KEY (`IdDispecer`) REFERENCES `users` (`userID`),
  ADD CONSTRAINT `interventii_ibfk_2` FOREIGN KEY (`IdApel`) REFERENCES `apeluri` (`IdApel`);

--
-- Constraints for table `interventiiechipe`
--
ALTER TABLE `interventiiechipe`
  ADD CONSTRAINT `interventiiechipe_ibfk_1` FOREIGN KEY (`IdInterventie`) REFERENCES `interventii` (`IdInterventie`),
  ADD CONSTRAINT `interventiiechipe_ibfk_2` FOREIGN KEY (`IdEchipa`) REFERENCES `echipe` (`IdEchipa`);

--
-- Constraints for table `membri`
--
ALTER TABLE `membri`
  ADD CONSTRAINT `membri_ibfk_1` FOREIGN KEY (`IdEchipa`) REFERENCES `echipe` (`IdEchipa`);

--
-- Constraints for table `urgenteapeluri`
--
ALTER TABLE `urgenteapeluri`
  ADD CONSTRAINT `urgenteapeluri_ibfk_1` FOREIGN KEY (`IdUrgenta`) REFERENCES `urgente` (`IdUrgenta`),
  ADD CONSTRAINT `urgenteapeluri_ibfk_2` FOREIGN KEY (`IdApel`) REFERENCES `apeluri` (`IdApel`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
