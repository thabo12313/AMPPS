-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 24, 2026 at 01:05 PM
-- Server version: 8.0.45
-- PHP Version: 8.2.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hospital_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `adminID` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `accessLevel` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`adminID`, `name`, `accessLevel`) VALUES
(1, 'Sarah Jenkins', 'Super Admin'),
(2, 'System Bot', 'Viewer'),
(3, 'Sarah Jenkins', 'Super Admin'),
(4, 'System Bot', 'Viewer');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `appointmentID` int NOT NULL,
  `dateTime` datetime NOT NULL,
  `status` enum('Pending','Requested','Confirmed','Completed','Cancelled') COLLATE utf8mb4_general_ci DEFAULT 'Pending',
  `patientID` int NOT NULL,
  `doctorID` int NOT NULL,
  `createdAt` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`appointmentID`, `dateTime`, `status`, `patientID`, `doctorID`, `createdAt`) VALUES
(1, '2026-06-15 09:00:00', 'Confirmed', 1, 1, '2026-05-24 13:03:41'),
(2, '2026-06-15 10:00:00', 'Pending', 2, 2, '2026-05-24 13:03:41'),
(3, '2026-06-18 14:00:00', 'Requested', 3, 3, '2026-05-24 13:03:41'),
(4, '2026-06-20 11:00:00', 'Cancelled', 1, 2, '2026-05-24 13:03:41');

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `doctorID` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `specialty` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `contactInfo` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `adminID` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`doctorID`, `name`, `specialty`, `contactInfo`, `adminID`) VALUES
(1, 'Dr. Smith', 'General Practitioner', '0711112222', 1),
(2, 'Dr. Jones', 'Cardiologist', '0713334444', 1),
(3, 'Dr. Mbeki', 'Pediatrician', '0715556666', NULL),
(4, 'Dr. Smith', 'General Practitioner', '0711112222', 1),
(5, 'Dr. Jones', 'Cardiologist', '0713334444', 1),
(6, 'Dr. Mbeki', 'Pediatrician', '0715556666', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `patientID` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `contactInfo` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `medicalHistory` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`patientID`, `name`, `contactInfo`, `medicalHistory`) VALUES
(1, 'John Doe', '0711234567', 'No prior conditions.'),
(2, 'Jane Eve', '0719876543', 'Allergic to Penicillin.'),
(3, 'Mike Brown', '0715551234', 'Previous knee surgery in 2023.'),
(4, 'John Doe', '0711234567', 'No prior conditions.'),
(5, 'Jane Eve', '0719876543', 'Allergic to Penicillin.'),
(6, 'Mike Brown', '0715551234', 'Previous knee surgery in 2023.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminID`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`appointmentID`),
  ADD KEY `fk_appointment_patient` (`patientID`),
  ADD KEY `fk_appointment_doctor` (`doctorID`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`doctorID`),
  ADD KEY `fk_doctor_admin` (`adminID`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`patientID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `adminID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `appointmentID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `doctorID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `patientID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `fk_appointment_doctor` FOREIGN KEY (`doctorID`) REFERENCES `doctor` (`doctorID`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_appointment_patient` FOREIGN KEY (`patientID`) REFERENCES `patient` (`patientID`) ON DELETE CASCADE;

--
-- Constraints for table `doctor`
--
ALTER TABLE `doctor`
  ADD CONSTRAINT `fk_doctor_admin` FOREIGN KEY (`adminID`) REFERENCES `admin` (`adminID`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
