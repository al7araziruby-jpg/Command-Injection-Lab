# Command-Injection-Lab

A practical cybersecurity lab demonstrating Command Injection vulnerabilities using PHP, Kali Linux, and Burp Suite.

## Project Overview
This project demonstrates how unsafe handling of user input can lead to operating system command execution.

## Tools Used
- Kali Linux
- PHP 8.4
- Burp Suite
- Firefox

## Practical Exercises
- Created a vulnerable PHP application in a local environment.
- Tested normal HTTP GET requests.
- Simulated a harmless Command Injection payload.
- Analyzed HTTP request logs.
- Used Burp Suite Decoder to decode URL-encoded input.

## Security Analysis
Identified suspicious input containing shell command separators and demonstrated how unsafe use of PHP's `system()` function can lead to Command Injection.

## Security Note
This application is intentionally vulnerable and is designed for local educational testing only. It must not be deployed to a public server.

## Learning Outcomes
- Understanding Command Injection.
- Analyzing suspicious HTTP requests.
- Identifying URL-encoded attack indicators.
- Understanding secure input handling.
