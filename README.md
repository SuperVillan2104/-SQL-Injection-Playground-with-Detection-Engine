# SQL Injection Playground & Detection Engine

An interactive Security Operations Center (SOC) dashboard demonstrating the mechanics of In-Band SQL Injection (SQLi) vulnerabilities and industry-standard remediation techniques. Built as part of the MSME Elevate Labs Internship.

##  Project Overview
This lab environment provides a hands-on approach to understanding offensive SQL exploitation and defensive secure coding. It features a custom cyberpunk-themed dashboard connecting to a live SQLite3 database. 

The project includes:
1. A **vulnerable authentication endpoint** (using raw string concatenation).
2. A **secured endpoint** (utilizing Prepared Statements).
3. An **automated detection engine** that deploys payloads to audit and flag vulnerabilities in real-time.

##  Features
* **Exploit Command Center:** Submit SQLi payloads (`' OR '1'='1`, `admin' --`) to immediately test backend logic.
* **Live System Trace Terminal:** Real-time visual feedback detailing SQL query execution and payload success/failure.
* **Data Vault Viewer:** A live-updating view of the SQLite database to visualize how payload truncation bypasses authentication checks.
* **Automated Detection Engine:** A programmatic auditing tool (`detector.php`) that automatically pings endpoints with payloads and parses responses to detect unpatched vulnerabilities.

## Technologies Used
* **Frontend:** HTML5, CSS3
* **Backend:** PHP
* **Database:** SQLite3
* **Automation:** PHP CLI & Stream Context API

##  How to Run Locally

**1. Initialize the Database**
Navigate to the project folder in  terminal and generate the local database:
```bash
php setup.php