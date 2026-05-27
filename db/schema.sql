-- Database schema based on ER Diagram for Barangay Clearance System

-- Entity: APPLICANT
CREATE TABLE IF NOT EXISTS `applicant` (
    `ApplicantID` INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
    `FirstName` TEXT NOT NULL,
    `LastName` TEXT NOT NULL,
    `Address` TEXT NOT NULL,
    `ContactNumber` TEXT NOT NULL,
    `BirthDate` DATE NOT NULL
);

-- Entity: BARANGAY_OFFICIAL
CREATE TABLE IF NOT EXISTS `barangay_official` (
    `OfficialID` INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
    `Position` TEXT NOT NULL,
    `Signature` TEXT NULL
);

-- Entity: CLEARANCE_TYPE
CREATE TABLE IF NOT EXISTS `clearance_type` (
    `TypeID` INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
    `TypeName` TEXT NOT NULL,
    `Description` TEXT NULL
);

-- Entity: REQUEST
CREATE TABLE IF NOT EXISTS `request` (
    `RequestID` INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
    `RequestDate` DATE NOT NULL,
    `Purpose` TEXT NOT NULL,
    `Status` TEXT NOT NULL,
    `ApplicantID` INTEGER NOT NULL,
    `OfficialID` INTEGER NOT NULL,
    `TypeID` INTEGER NOT NULL,
    FOREIGN KEY (`ApplicantID`) REFERENCES `applicant` (`ApplicantID`) ON DELETE CASCADE,
    FOREIGN KEY (`OfficialID`) REFERENCES `barangay_official` (`OfficialID`) ON DELETE CASCADE,
    FOREIGN KEY (`TypeID`) REFERENCES `clearance_type` (`TypeID`) ON DELETE CASCADE
);