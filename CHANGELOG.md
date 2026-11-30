# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-11-30

### Added
- `Api\Csv\CsvLineInterface` and `Api\Csv\CsvCellInterface`: CSV lines ended by CRLF whose fields are quoted as
  RFC 4180 says, also when they hold a semicolon or a tab, and never start a spreadsheet formula (a leading `=`, `+`,
  `-`, `@`, tab or carriage return, or a `=`, `+`, `-` or `@` after a semicolon, tab or line break, gets a `'`).
- `Api\Csv\FormulaGuardInterface`: the value-level half of the CSV cell, for a writer that quotes fields itself
  (Magento's grid export, for one). `guard()` prefixes `'` under the same formula rule and never quotes; `CsvCell`
  applies it before quoting, so the rule has one owner.
- `Api\Pdf\PdfWriterInterface` and `Api\Pdf\PdfWriterFactoryInterface`: one stateful writer per PDF document, with
  headings, label and value pairs and paragraphs on A4 pages in the FreeSerif font file of the installation. Texts
  are wrapped to their column, cleaned of control characters, drawn as text runs and continued on new pages.
- `Api\Archive\ZipWriterInterface`: zip archives written in memory in pure PHP, with fixed timestamps and permissions
  so the same files give the same bytes. Unsafe paths and sizes beyond plain zip are refused.
- `Api\Download\FileAttachmentFactoryInterface`: a response that streams a file a megabyte at a time as a private
  attachment (no-store caching, `Pragma`, an `Expires` in the past, `nosniff`, `Content-Length`, an ASCII file name
  plus the full name as RFC 5987 `filename*`).
- `Api\Download\ContentAttachmentFactoryInterface`: the same private attachment for bytes made in memory, such as a
  PDF a writer just finished. Both responses take their headers from one place.
