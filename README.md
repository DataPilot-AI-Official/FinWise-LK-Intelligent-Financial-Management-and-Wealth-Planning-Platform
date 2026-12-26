# 💰 FinWise LK
### Smart Personal Finance Management | Android Application

<p align="center">
  <strong>Take Control of Your Money. Plan Smarter. Build a Better Financial Future.</strong>
</p>

<p align="center">
  An Android-based personal finance management application designed to help users calculate, compare, track, and plan their financial activities through a collection of practical financial tools.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Platform-Android-3DDC84?style=for-the-badge&logo=android&logoColor=white" />
  <img src="https://img.shields.io/badge/Language-Java-orange?style=for-the-badge&logo=java&logoColor=white" />
  <img src="https://img.shields.io/badge/Backend-PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/Database-MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/IDE-Android%20Studio-3DDC84?style=for-the-badge&logo=androidstudio&logoColor=white" />
</p>

---

## 📌 Table of Contents

- [Overview](#-overview)
- [Project Objectives](#-project-objectives)
- [Key Features](#-key-features)
- [Financial Modules](#-financial-modules)
- [Technology Stack](#-technology-stack)
- [System Architecture](#-system-architecture)
- [Database Design](#-database-design)
- [API Integration](#-api-integration)
- [Application Screenshots](#-application-screenshots)
- [Installation and Setup](#-installation-and-setup)
- [Security Considerations](#-security-considerations)
- [Future Improvements](#-future-improvements)
- [Project Structure](#-project-structure)
- [Author](#-author)
- [License](#-license)

---

## 🌟 Overview

**FinWise LK** is a personal finance management Android application developed to simplify everyday financial calculations and improve financial planning.

Managing personal finances involves making important decisions about savings, fixed deposits, loans, salary deductions, investments, and financial goals. These calculations can become complicated when users need to compare different financial options.

FinWise LK brings several of these financial tools together in one application.

The application provides an interactive mobile interface where users can perform financial calculations, compare available fixed deposit rates from supported banks, manage savings goals, and store their financial calculation records.

The backend is developed using PHP, with MySQL providing persistent data storage.

### 🎯 Project Vision

To create a practical and accessible financial management solution that helps individuals make informed financial decisions through simple calculations, organized financial records, and goal-based planning.

---

## 🎯 Project Objectives

- Develop an easy-to-use Android personal finance application.
- Simplify common financial calculations.
- Help users compare fixed deposit interest rates.
- Provide loan repayment and EMI calculations.
- Estimate salary deductions and take-home salary.
- Support investment growth calculations.
- Help users plan and monitor financial goals.
- Integrate Android, PHP, and MySQL through REST-style API communication.
- Store user accounts and financial records in a centralized database.

---

## 🚀 Key Features

| Feature | Description |
|---|---|
| 🔐 User Authentication | User registration and login |
| 🏦 Fixed Deposit Calculator | Calculate interest and maturity amounts |
| 📊 FD Comparison | Compare supported bank FD rates |
| 💳 Loan Calculator | Calculate monthly EMI and total repayment |
| 💼 Salary Calculator | Estimate EPF, APIT and net salary |
| 📈 Investment Calculator | Estimate investment growth and returns |
| 🎯 Financial Goal Planner | Set savings targets and track progress |
| 🗄️ Database Integration | Store financial records using MySQL |
| 📱 Mobile Interface | Android application with a dark navy and gold theme |

---

## 💡 Financial Modules

### 1. 🏦 Fixed Deposit Calculator

Calculate the expected interest and maturity value of a fixed deposit.

**Main capabilities:**
- Enter the deposit amount.
- Select the interest rate.
- Choose the deposit period.
- Calculate estimated interest.
- View the maturity amount.
- Save calculation records.

### 2. 📊 Fixed Deposit Comparison

Compare fixed deposit rates from supported banks to identify potentially better deposit options.

**Main capabilities:**
- Retrieve bank rates from the backend.
- Filter rates according to deposit periods.
- Compare available interest rates.
- Calculate estimated returns.
- Display comparison results.
- Save the selected calculation.

### 3. 💳 Loan Calculator

Estimate loan repayment amounts using a reducing-balance EMI calculation.

**Main capabilities:**
- Enter the loan amount.
- Enter the annual interest rate.
- Select the repayment period.
- Calculate monthly EMI.
- Calculate total interest.
- Calculate total repayment amount.
- Save loan calculation records.

### 4. 💼 Salary Calculator

Estimate salary deductions and take-home salary.

**Main capabilities:**
- Enter gross salary.
- Estimate employee EPF contributions.
- Estimate APIT deductions.
- Calculate estimated net salary.
- Display employer EPF and ETF information.
- Save salary calculation records.

*Note: Salary tax calculations are estimates and should be checked against current Sri Lankan tax regulations before financial decisions are made.*

### 5. 📈 Investment Calculator

Estimate the potential growth of an investment over a selected period.

**Main capabilities:**
- Enter initial investment.
- Enter monthly investment contributions.
- Set the expected annual return.
- Select the investment period.
- Calculate total invested amount.
- Estimate potential profit.
- Display estimated final investment value.
- Save investment calculation records.

*Investment projections are estimates, not guaranteed returns.*

### 6. 🎯 Financial Goal Planner

Create savings goals and calculate the amount required to achieve them.

**Main capabilities:**
- Create a financial goal.
- Set the target amount.
- Enter current savings.
- Select the target period.
- Calculate the remaining amount.
- Estimate required monthly savings.
- Display savings progress.
- Store goals in the database.

---

## 🛠️ Technology Stack

### Frontend – Android Application

| Technology | Purpose |
|---|---|
| Java | Application development |
| XML | User interface design |
| Android Studio | Development environment |
| Android SDK | Android application framework |
| SharedPreferences | Local login session persistence |

### Backend – Server-Side Development

| Technology | Purpose |
|---|---|
| PHP | Backend logic and API development |
| MySQL
