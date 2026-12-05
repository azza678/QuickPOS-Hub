# QuickPOS-Hub



A responsive PHP-based marketing landing page for QuickPOS Point of Sale (POS) software, developed as a semester project for CS4002 - Fundamentals of Software Project Management at FAST National University of Computer and Emerging Sciences, Chiniot-Faisalabad Campus.



## Project Overview



QuickPOS-Hub is a modern landing page designed to present a fictional Point of Sale (POS) software product. It provides information about the product, its features, pricing plans, and a contact form.



The project demonstrates responsive web development, PHP server-side validation, Agile project management using Jira, GitHub collaboration, and Continuous Integration (CI) using GitHub Actions.





## Features



- Responsive navigation bar

- Hero section with POS dashboard mockup

- Product features section

- Pricing plans

- Contact form with server-side validation

- Success and error feedback for form submissions

- Responsive footer with social links

- Automated contact form validation tests

- GitHub Actions CI workflow



## Technologies Used



- HTML5

- CSS3

- JavaScript

- PHP

- Git and GitHub

- Jira

- GitHub Actions



## Project Structure

```text
QuickPOS-Hub/
|-- assets/
|   |-- css/
|   |   `-- style.css
|   `-- js/
|       `-- script.js
|-- includes/
|   `-- validation.php
|-- tests/
|   `-- contact_validation_test.php
|-- .github/
|   `-- workflows/
|       `-- ci.yml
|-- index.php
`-- README.md



```

## Requirements



To run this project locally, you need:



- PHP 8.3 or later

- A web browser

- Git (optional, for cloning the repository)



## Installation and Setup



1. Clone the repository:



```bash

git clone https://github.com/azza678/QuickPOS-Hub.git

```



2. Open the project directory:



```bash

cd QuickPOS-Hub

```



3. Start the PHP development server:



```bash

php -S localhost:8000

```



4. Open the following address in your browser:



```text

http://localhost:8000

```



## Contact Form Validation



The contact form uses PHP server-side validation to check submitted information.



Validation includes:



- Name cannot be empty.

- Name cannot contain only whitespace.

- Email must have a valid format.

- Email must include a valid domain.

- Message cannot be empty.

- Message cannot contain only whitespace.

- Valid contact details are accepted.



## Running Automated Tests



Run the following command from the project directory:



```bash

php tests/contact_validation_test.php

```



The test suite checks valid and invalid contact form inputs.



## Continuous Integration



The project uses GitHub Actions for automated validation and testing.



The CI workflow:



- Runs on pushes to main, feature, and bugfix branches.

- Runs on pull requests targeting main.

- Checks PHP syntax.

- Executes automated contact form tests.

- Supports manual workflow execution.



Workflow configuration:



```text

.github/workflows/ci.yml

```



## Project Management



Jira was used to manage the project using Agile and Scrum practices.



Project management activities include:



- Epics and user stories

- Task assignments

- Priorities and story points

- Sprint planning

- Issue tracking

- Progress monitoring



## GitHub Collaboration



GitHub was used for version control and team collaboration.



The project uses:



- Feature branches

- Issue-related commits

- Pull requests

- Code reviews

- Merging changes into the main branch

- GitHub Actions for CI



## Repository



GitHub Repository: https://github.com/azza678/QuickPOS-Hub



## Academic Information



**Course:** CS4002 - Fundamentals of Software Project Management



**University:** FAST National University of Computer and Emerging Sciences



**Campus:** Chiniot-Faisalabad Campus



**Project:** QuickPOS-Hub
