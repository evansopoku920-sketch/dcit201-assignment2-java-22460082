# Question 4: Abstraction – Report Exporters

## Introduction

This project demonstrates abstraction in PHP by creating a report exporting system.

The system exports student lab scores into two formats:

- CSV for spreadsheets.
- Markdown for GitHub.

## Classes and Components

### 1. Exportable Interface

The Exportable interface defines two methods:

- export()
- getFileExtension()

Any class implementing this interface must provide these methods.

### 2. Timestampable Trait

The Timestampable trait provides a reusable stamp() method.

It adds the generation date to the report.

### 3. ReportExporter Abstract Class

ReportExporter is an abstract class that implements Exportable and uses Timestampable.

It contains:
- Title
- Date
- formatHeader()
- formatRow()
- formatFooter()
- export()

It provides the common steps for generating reports.

### 4. CsvExporter

CsvExporter extends ReportExporter.

It separates values with commas and uses the csv file extension.

### 5. MarkdownExporter

MarkdownExporter extends ReportExporter.

It creates a Markdown heading and table and uses the md file extension.

## Why export() Is Final

The export() method is final because the main export process should remain the same for every report type.

It ensures that every exporter follows the same steps:
1. Build the header.
2. Process each row.
3. Add the footer.

This prevents subclasses from changing the main export process.

## Why formatHeader() and formatRow() Are Abstract

These methods are abstract because different exporters format their reports differently.

CsvExporter uses commas, while MarkdownExporter uses headings and tables.

Therefore, each child class must provide its own implementation.

## Difference Between Interface, Abstract Class and Trait

### Interface

An interface defines methods that implementing classes must provide. It specifies what a class should do.

### Abstract Class

An abstract class provides shared properties and methods while requiring subclasses to implement certain methods.

It specifies the common structure and behaviour of related classes.

### Trait

A trait allows reusable methods to be shared between different classes without requiring inheritance.

In this project, Timestampable provides the stamp() method.

## Conclusion

This project demonstrates abstraction through interfaces, abstract classes and traits.

It also demonstrates code reuse and method overriding by allowing different exporters to use the same export process while producing different file formats.