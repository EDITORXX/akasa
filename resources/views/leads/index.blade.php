@extends('layouts.app')

@section('title', 'Leads')

@push('styles')
<style>
    :root {
        --dark-bg: #1a1a1a;
        --dark-card: #2d2d2d;
        --dark-border: #404040;
        --dark-text: #ffffff;
        --accent-red: #D22027;
        --accent-red-hover: #B01D23;
        --status-new: #ffc107;
        --status-follow-up: #17a2b8;
        --status-visit-done: #28a745;
        --status-negotiation: #ff9800;
    }

    body.dark-mode {
        background: var(--dark-bg) !important;
        color: var(--dark-text) !important;
    }

    .dark-mode-toggle {
        position: fixed;
        top: 80px;
        right: 20px;
        z-index: 1000;
        display: flex;
        align-items: center;
        gap: 10px;
        background: white;
        padding: 8px 15px;
        border-radius: 25px;
        border: 1px solid #e0e0e0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    body.dark-mode .dark-mode-toggle {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
    }

    .dark-mode-toggle label {
        color: #333;
        margin: 0;
        font-size: 14px;
        cursor: pointer;
    }

    body.dark-mode .dark-mode-toggle label {
        color: var(--dark-text);
    }

    .dark-mode-toggle .form-switch {
        margin: 0;
    }

    .dark-mode-toggle .form-check-input {
        width: 50px;
        height: 25px;
        cursor: pointer;
    }

    .dark-mode-toggle .form-check-input:checked {
        background-color: var(--accent-red);
        border-color: var(--accent-red);
    }

    .leads-container {
        padding: 20px;
        min-height: auto;
        overflow: visible;
    }

    body {
        overflow-x: hidden;
    }

    .leads-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding: 20px;
        background: white;
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    body.dark-mode .leads-header {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
    }

    .leads-header h1 {
        color: #333;
        margin: 0;
    }

    body.dark-mode .leads-header h1 {
        color: var(--dark-text);
    }

    .filters-section {
        background: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        border: 1px solid #e0e0e0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    body.dark-mode .filters-section {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
    }

    .filters-section .form-control,
    .filters-section .form-select {
        background: white;
        border: 1px solid #ddd;
        color: #333;
    }

    body.dark-mode .filters-section .form-control,
    body.dark-mode .filters-section .form-select {
        background: var(--dark-bg);
        border: 1px solid var(--dark-border);
        color: var(--dark-text);
    }

    .filters-section .form-label {
        color: #333;
    }

    body.dark-mode .filters-section .form-label {
        color: var(--dark-text);
    }

    .leads-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .lead-card {
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    body.dark-mode .lead-card {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
    }

    .lead-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(210, 32, 39, 0.3);
        border-color: var(--accent-red);
    }

    .lead-card.highlighted {
        background: rgba(210, 32, 39, 0.1);
        border: 2px solid var(--accent-red);
    }

    .lead-card.expired {
        background: #e9ecef !important;
        opacity: 0.7;
        border-color: #adb5bd !important;
        cursor: not-allowed;
    }

    .lead-card.expired:hover {
        transform: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        border-color: #adb5bd !important;
    }

    body.dark-mode .lead-card.expired {
        background: #495057 !important;
        border-color: #6c757d !important;
    }

    .lead-card .field-label {
        color: var(--accent-red);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
        letter-spacing: 0.5px;
    }

    .lead-card .field-value {
        color: #333;
        font-size: 16px;
        font-weight: 500;
        margin-bottom: 15px;
    }

    body.dark-mode .lead-card .field-value {
        color: var(--dark-text);
    }

    .lead-card .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-badge.new {
        background: var(--status-new);
        color: #000;
    }

    .status-badge.follow-up {
        background: var(--status-follow-up);
        color: #fff;
    }

    .status-badge.visit-done {
        background: var(--status-visit-done);
        color: #fff;
    }

    .status-badge.negotiation {
        background: var(--status-negotiation);
        color: #fff;
    }

    .status-badge.in-progress {
        background: #17a2b8;
        color: #fff;
    }

    .status-badge.completed {
        background: #28a745;
        color: #fff;
    }

    .lead-card .divider {
        height: 1px;
        background: rgba(0, 0, 0, 0.1);
        margin: 15px 0;
    }

    body.dark-mode .lead-card .divider {
        background: rgba(255, 255, 255, 0.1);
    }

    .btn-view-more {
        background: linear-gradient(135deg, var(--accent-red) 0%, var(--accent-red-hover) 100%);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        width: 100%;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-view-more:hover {
        background: linear-gradient(135deg, var(--accent-red-hover) 0%, var(--accent-red) 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(210, 32, 39, 0.4);
    }

    /* Dark Mode Modal */
    .dark-mode .modal-content {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        color: var(--dark-text);
    }

    .dark-mode .modal-header {
        background: var(--accent-red);
        border-bottom: none;
        border-radius: 10px 10px 0 0;
    }

    .dark-mode .modal-header .modal-title {
        color: white;
        font-weight: 700;
    }

    .dark-mode .modal-header .btn-close {
        filter: invert(1);
    }

    .dark-mode .modal-body {
        background: var(--dark-card);
    }

    .dark-mode .info-field {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--dark-border);
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
    }

    .dark-mode .info-field-label {
        color: var(--accent-red);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .dark-mode .info-field-value {
        color: var(--dark-text);
        font-size: 16px;
        font-weight: 500;
    }

    .dark-mode .lead-info-section {
        background: rgba(255, 255, 255, 0.03);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .dark-mode .lead-info-section h5 {
        color: var(--dark-text);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dark-mode .status-tag {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
        background: var(--status-new);
        color: #000;
    }

    .dark-mode .btn-close-modal {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        color: var(--dark-text);
        padding: 10px 30px;
        border-radius: 8px;
    }

    .dark-mode .btn-close-modal:hover {
        background: var(--dark-bg);
        border-color: var(--accent-red);
    }

    /* Pagination Dark Mode */
    .dark-mode .pagination .page-link {
        background: var(--dark-card);
        border-color: var(--dark-border);
        color: var(--dark-text);
    }

    .dark-mode .pagination .page-link:hover {
        background: var(--accent-red);
        border-color: var(--accent-red);
        color: white;
    }

    .dark-mode .pagination .page-item.active .page-link {
        background: var(--accent-red);
        border-color: var(--accent-red);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--dark-text);
    }

    .empty-state i {
        font-size: 64px;
        color: var(--accent-red);
        margin-bottom: 20px;
    }

    /* Fix for any overflow or extra content */
    html, body {
        overflow-x: hidden;
        max-width: 100%;
    }

    .container-fluid {
        overflow-x: hidden;
    }

    main {
        overflow-x: hidden;
        position: relative;
    }

    /* Remove any pseudo-elements that might create arrows */
    *::before,
    *::after {
        box-sizing: border-box;
    }

    /* Hide any unwanted decorative elements */
    .leads-container::after,
    .leads-container::before,
    .leads-grid::after,
    .leads-grid::before {
        display: none !important;
        content: none !important;
    }

    /* Ensure pagination doesn't create extra shapes */
    .pagination {
        margin: 20px 0;
        justify-content: center;
        position: relative;
    }

    .pagination .page-link {
        border-radius: 5px;
        margin: 0 2px;
        text-decoration: none;
    }

    /* Hide any large decorative arrows or SVG elements */
    .pagination::before,
    .pagination::after,
    .pagination > *::before,
    .pagination > *::after {
        display: none !important;
        content: none !important;
    }

    /* Hide any SVG arrows that might be rendered */
    .pagination svg,
    .pagination path,
    .pagination polygon {
        display: none !important;
    }

    /* Ensure pagination container doesn't overflow */
    .pagination-wrapper {
        overflow: hidden;
        position: relative;
        max-width: 100%;
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
        height: auto;
        min-height: auto;
    }

    /* Hide blank space below pagination */
    .pagination-wrapper::after {
        display: none !important;
        content: none !important;
    }

    /* Remove any margin/padding after pagination */
    .pagination-wrapper + * {
        margin-top: 0 !important;
    }

    /* Ensure no extra space after pagination */
    .leads-container > .pagination-wrapper:last-child {
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
    }

    /* Hide blank area below pagination */
    .leads-container::after {
        display: none !important;
        content: none !important;
        height: 0 !important;
    }

    /* Remove any blank space after leads container */
    .leads-container {
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
    }

    /* Hide blank space after pagination in all cases */
    .pagination-wrapper {
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
        margin-top: 20px;
    }

    .pagination {
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
    }

    /* Hide any blank area below the leads section */
    .leads-grid + .pagination-wrapper {
        margin-top: 20px;
        margin-bottom: 0 !important;
    }

    /* Ensure footer doesn't create blank space */
    footer {
        margin-top: 20px !important;
        padding-top: 20px;
    }

    /* Hide any blank area in main container */
    main.container-fluid {
        padding-bottom: 0 !important;
    }

    main.container-fluid::after {
        display: none !important;
        content: none !important;
        height: 0 !important;
    }

    /* Hide blank space after pagination wrapper */
    .pagination-wrapper::after {
        display: none !important;
        content: none !important;
        height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Remove any extra space below the page */
    body > .container-fluid:last-child,
    main > .container-fluid:last-child {
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }

    /* Ensure no blank area appears */
    .leads-container + * {
        margin-top: 0 !important;
    }

    /* Hide any large arrow shapes outside pagination */
    body > svg,
    body > path,
    main > svg,
    main > path,
    .container-fluid > svg,
    .container-fluid > path {
        display: none !important;
    }

    /* Prevent any overflow creating visual artifacts */
    .leads-container {
        position: relative;
        z-index: 1;
    }

    /* Ensure footer doesn't have extra elements */
    footer::before,
    footer::after {
        display: none !important;
        content: none !important;
    }

    /* Hide any large decorative arrows or SVG elements outside pagination */
    body > svg:not(.navbar svg):not(.pagination svg),
    body > path:not(.navbar path):not(.pagination path),
    main > svg:not(.pagination svg),
    main > path:not(.pagination path),
    .container-fluid > svg:not(.pagination svg),
    .container-fluid > path:not(.pagination path) {
        display: none !important;
        visibility: hidden !important;
    }

    /* Specifically hide large SVG elements that might be arrows */
    svg[width][height]:not(.navbar svg):not(.pagination svg):not(.bi) {
        max-width: 50px !important;
        max-height: 50px !important;
        overflow: hidden !important;
    }

    /* Hide any elements with large dimensions that might be arrows */
    *[style*="width: 100px"]:not(.lead-card):not(.pagination *):not(.btn),
    *[style*="width: 200px"]:not(.lead-card):not(.pagination *):not(.btn),
    *[style*="height: 100px"]:not(.lead-card):not(.pagination *):not(.btn),
    *[style*="height: 200px"]:not(.lead-card):not(.pagination *):not(.btn) {
        display: none !important;
    }

    /* Ensure no overflow creates visual artifacts */
    .leads-container {
        overflow: hidden;
        position: relative;
    }

    /* Hide any pseudo-elements creating arrows in pagination wrapper */
    .pagination-wrapper::before,
    .pagination-wrapper::after {
        display: none !important;
        content: none !important;
    }

    /* Ensure pagination only shows text links, no large icons */
    .pagination .page-link i,
    .pagination .page-link svg {
        font-size: 14px !important;
        width: 14px !important;
        height: 14px !important;
    }

    /* Lead Details Modal */
    .lead-details-modal .modal-dialog {
        max-width: 900px;
        margin: 1.75rem auto;
    }

    .lead-details-modal .modal-content {
        border-radius: 10px;
        overflow: hidden;
        max-width: 100%;
    }

    .lead-details-modal .modal-header {
        background: var(--accent-red);
        color: white;
        border: none;
        padding: 20px 30px;
        flex-shrink: 0;
    }

    .lead-details-modal .modal-header .modal-title {
        font-weight: 700;
        font-size: 20px;
        word-wrap: break-word;
    }

    .lead-details-modal .modal-header .btn-close {
        filter: invert(1);
        opacity: 1;
    }

    .lead-details-modal .modal-body {
        padding: 30px;
        background: white;
        max-height: calc(80vh - 120px);
        overflow-y: auto;
        overflow-x: hidden;
        word-wrap: break-word;
        min-height: 200px;
    }

    .lead-details-modal .modal-footer {
        flex-shrink: 0;
        padding: 15px 30px;
    }

    .lead-details-modal .modal-body * {
        box-sizing: border-box;
    }

    .lead-details-modal .lead-info-section {
        overflow: visible;
        width: 100%;
    }

    .lead-details-modal .info-field {
        overflow: visible;
        word-wrap: break-word;
        white-space: normal;
        min-height: auto;
    }

    .lead-details-modal .info-field-label,
    .lead-details-modal .info-field-value {
        overflow: visible;
        word-wrap: break-word;
        white-space: normal;
    }

    .lead-details-modal .modal-footer {
        background: #f8f9fa;
        border-top: 1px solid #dee2e6;
        padding: 15px 30px;
    }

    /* Lead Info Section Styles (for modal) */
    .lead-info-section {
        margin-bottom: 30px;
        width: 100%;
        overflow: visible;
    }

    .lead-info-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .lead-info-header h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: #333;
    }

    .lead-info-header i {
        font-size: 20px;
        color: var(--accent-red);
    }

    .status-tag {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-tag.new {
        background: var(--status-new);
        color: #000;
    }

    .status-tag.follow-up {
        background: #17a2b8;
        color: #fff;
    }

    .status-tag.visit-done {
        background: #28a745;
        color: #fff;
    }

    .status-tag.negotiation {
        background: var(--status-negotiation);
        color: #fff;
    }

    .status-tag.in-progress {
        background: #17a2b8;
        color: #fff;
    }

    .status-tag.completed {
        background: #28a745;
        color: #fff;
    }

    .info-field {
        background: rgba(0, 0, 0, 0.02);
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        position: relative;
        padding-left: 50px;
        overflow: visible;
        word-wrap: break-word;
        white-space: normal;
        box-sizing: border-box;
        min-height: auto;
    }

    .info-field::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 15px;
        bottom: 15px;
        width: 4px;
        background: var(--accent-red);
        border-radius: 2px;
    }

    .info-field-label {
        color: #666;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
        letter-spacing: 0.5px;
        display: block;
        overflow: visible;
        word-wrap: break-word;
        white-space: normal;
    }

    .info-field-value {
        color: #333;
        font-size: 16px;
        font-weight: 500;
        overflow: visible;
        word-wrap: break-word;
        white-space: normal;
        line-height: 1.5;
    }

    /* Additional Info Card (Remark, Purpose, Finalize Time Period) */
    .additional-info-card {
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
    }

    .info-card-section {
        margin-bottom: 20px;
    }

    .info-card-section:last-child {
        margin-bottom: 0;
    }

    .info-card-label {
        color: #666;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .info-card-value {
        color: #333;
        font-size: 14px;
        line-height: 1.5;
    }

    /* Dark Mode for Lead Details Modal */
    body.dark-mode .lead-details-modal .modal-content {
        background: #1a1a1a;
        border: 1px solid #404040;
        overflow: visible;
    }

    body.dark-mode .lead-details-modal .modal-body {
        background: #1a1a1a;
        color: #fff;
        overflow-y: auto;
        overflow-x: hidden;
        max-height: calc(80vh - 120px);
        padding: 30px !important;
        word-wrap: break-word;
        min-height: 200px;
        box-sizing: border-box;
    }

    body.dark-mode .lead-details-modal .modal-footer {
        background: #1a1a1a;
        border-top: 1px solid #404040;
        padding: 15px 30px;
        flex-shrink: 0;
    }

    body.dark-mode .lead-info-section {
        margin-bottom: 30px;
        overflow: visible;
        width: 100%;
    }

    body.dark-mode .lead-info-header {
        margin-bottom: 20px;
    }

    body.dark-mode .lead-info-header h5 {
        color: #fff;
        margin: 0;
        font-size: 18px;
        font-weight: 600;
    }

    body.dark-mode .info-field {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        position: relative;
        padding-left: 50px;
        overflow: visible;
        word-wrap: break-word;
        white-space: normal;
        min-height: auto;
        box-sizing: border-box;
    }

    body.dark-mode .info-field::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 15px;
        bottom: 15px;
        width: 4px;
        background: var(--accent-red);
        border-radius: 2px;
    }

    body.dark-mode .info-field-label {
        color: #bbb;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
        letter-spacing: 0.5px;
        display: block;
        overflow: visible;
        white-space: normal;
        word-wrap: break-word;
    }

    body.dark-mode .info-field-value {
        color: #fff;
        font-size: 16px;
        font-weight: 500;
        overflow: visible;
        word-wrap: break-word;
        white-space: normal;
        line-height: 1.5;
    }

    body.dark-mode .additional-info-card {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
        overflow: visible;
    }

    body.dark-mode .info-card-label {
        color: #bbb;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    body.dark-mode .info-card-value {
        color: #fff;
        font-size: 14px;
        line-height: 1.5;
        word-wrap: break-word;
        white-space: normal;
    }

    body.dark-mode .lead-details-modal .modal-footer .btn {
        background: #404040;
        border-color: #404040;
        color: #fff;
    }

    body.dark-mode .lead-details-modal .modal-footer .btn:hover {
        background: #505050;
        color: #fff;
    }

    /* Fix overflow issues in dark mode - same spacing as light mode */
    body.dark-mode .lead-details-modal .row {
        margin-left: -15px;
        margin-right: -15px;
        overflow: visible;
        display: flex;
        flex-wrap: wrap;
    }

    body.dark-mode .lead-details-modal .col-md-6 {
        padding-left: 15px;
        padding-right: 15px;
        overflow: visible;
        flex: 0 0 50%;
        max-width: 50%;
        box-sizing: border-box;
    }

    /* Ensure all content is visible in dark mode */
    body.dark-mode .lead-details-modal .modal-body * {
        box-sizing: border-box;
    }

    body.dark-mode .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.8);
    }

    /* Hide large arrows at the bottom - Comprehensive rules */
    body > svg:not(.navbar svg):not(.modal svg),
    body > path:not(.navbar path):not(.modal path),
    body > polygon:not(.navbar polygon):not(.modal polygon),
    body > polyline:not(.navbar polyline):not(.modal polyline),
    main > svg:not(.navbar svg):not(.modal svg):not(.pagination svg),
    main > path:not(.navbar path):not(.modal path):not(.pagination path),
    main > polygon:not(.navbar polygon):not(.modal polygon):not(.pagination polygon),
    main > polyline:not(.navbar polyline):not(.modal polyline):not(.pagination polyline),
    .container-fluid > svg:not(.navbar svg):not(.modal svg):not(.pagination svg),
    .container-fluid > path:not(.navbar path):not(.modal path):not(.pagination path),
    .container-fluid > polygon:not(.navbar polygon):not(.modal polygon):not(.pagination polygon),
    .container-fluid > polyline:not(.navbar polyline):not(.modal polyline):not(.pagination polyline),
    .leads-container > svg:not(.navbar svg):not(.modal svg):not(.pagination svg),
    .leads-container > path:not(.navbar path):not(.modal path):not(.pagination path),
    .leads-container > polygon:not(.navbar polygon):not(.modal polygon):not(.pagination polygon),
    .leads-container > polyline:not(.navbar polyline):not(.modal polyline):not(.pagination polyline),
    footer > svg:not(.navbar svg):not(.modal svg),
    footer > path:not(.navbar path):not(.modal path),
    footer > polygon:not(.navbar polygon):not(.modal polygon),
    footer > polyline:not(.navbar polyline):not(.modal polyline) {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        height: 0 !important;
        width: 0 !important;
        max-height: 0 !important;
        max-width: 0 !important;
        position: absolute !important;
        left: -9999px !important;
    }

    /* Hide any large decorative arrows */
    svg[width][height]:not(.navbar svg):not(.pagination svg):not(.bi):not(.modal svg):not(.bi-arrow) {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
    }

    /* Hide any elements that might be creating large arrows */
    *[style*="arrow"]:not(.lead-card):not(.pagination *):not(.btn):not(.modal *):not(.navbar *),
    *[class*="arrow"]:not(.lead-card):not(.pagination *):not(.btn):not(.modal *):not(.navbar *):not(.bi-arrow):not([class*="bi-arrow"]) {
        display: none !important;
        visibility: hidden !important;
    }

    /* Specifically target large arrow shapes - hide any SVG with large dimensions */
    svg[width]:not(.navbar svg):not(.pagination svg):not(.modal svg):not(.bi),
    svg[height]:not(.navbar svg):not(.pagination svg):not(.modal svg):not(.bi) {
        max-width: 50px !important;
        max-height: 50px !important;
        overflow: hidden !important;
    }

    /* Hide any large arrow-like paths */
    path[d*="M"][d*="L"]:not(.navbar path):not(.pagination path):not(.modal path):not(.bi path) {
        display: none !important;
        visibility: hidden !important;
    }

    /* Hide any pseudo-elements creating arrows */
    body::after,
    body::before,
    main::after,
    main::before,
    .container-fluid::after,
    .container-fluid::before,
    .leads-container::after,
    .leads-container::before,
    .pagination-wrapper::after,
    .pagination-wrapper::before {
        display: none !important;
        content: none !important;
        visibility: hidden !important;
    }

    /* Additional rule to hide any element positioned at bottom that might be an arrow */
    *[style*="bottom"]:not(.navbar *):not(.modal *):not(.pagination *):not(.btn):not(.lead-card):not(.dark-mode-toggle) {
        max-height: 100px !important;
        overflow: hidden !important;
    }

    /* Hide any element with large width that might be an arrow */
    *[style*="width: 200px"]:not(.lead-card):not(.pagination *):not(.btn):not(.modal *):not(.navbar *),
    *[style*="width: 300px"]:not(.lead-card):not(.pagination *):not(.btn):not(.modal *):not(.navbar *),
    *[style*="width: 400px"]:not(.lead-card):not(.pagination *):not(.btn):not(.modal *):not(.navbar *),
    *[style*="width: 500px"]:not(.lead-card):not(.pagination *):not(.btn):not(.modal *):not(.navbar *) {
        display: none !important;
        visibility: hidden !important;
    }

    /* Status Update Panel Styles for Modal */
    .status-update-panel {
        background: rgba(255, 240, 245, 0.5);
        border-radius: 10px;
        padding: 20px;
        margin-top: 30px;
        border: 1px solid rgba(210, 32, 39, 0.2);
    }

    .status-update-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .status-update-header i {
        color: #8B5CF6;
        font-size: 20px;
    }

    .status-update-header h5 {
        margin: 0;
        color: #333;
        font-weight: 600;
    }

    .status-update-form .form-group {
        margin-bottom: 15px;
    }

    .status-update-form .form-label {
        color: #666;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .status-update-form .form-select,
    .status-update-form .form-control {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 10px;
    }

    .status-update-actions {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
    }

    .btn-add-status {
        background: var(--accent-red);
        border: none;
        color: white;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-add-status:hover {
        background: var(--accent-red-hover);
        color: white;
    }

    .status-history-section {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid rgba(0, 0, 0, 0.1);
    }

    .status-history-title {
        color: #333;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .status-history-list {
        max-height: 500px;
        overflow-y: auto;
        padding: 10px 0;
    }

    .status-history-item {
        background: white;
        border-radius: 0;
        padding: 15px 20px;
        margin-bottom: 0;
        border-left: 4px solid var(--accent-red);
        position: relative;
        padding-left: 25px;
    }

    .status-history-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--accent-red);
    }

    .status-history-status {
        margin-bottom: 8px;
    }

    .status-history-status strong {
        color: #333;
        font-size: 16px;
        font-weight: 700;
    }

    .status-history-date {
        color: #666;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .status-history-notes {
        color: #333;
        font-size: 14px;
        margin-top: 8px;
        margin-bottom: 5px;
    }

    .status-history-user {
        color: #666;
        font-size: 13px;
        margin-top: 5px;
    }

    .status-badge-card {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .status-history-button-section {
        margin-top: 20px;
        text-align: center;
    }

    .btn-view-status-history {
        background: var(--accent-red);
        border: none;
        color: white;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-view-status-history:hover {
        background: var(--accent-red-hover);
        color: white;
    }

    /* Status History Modal Styles */
    .status-history-modal .modal-content {
        border-radius: 10px;
        overflow: hidden;
    }

    .status-history-modal .modal-header {
        background: var(--accent-red);
        color: white;
        border: none;
        padding: 20px 30px;
    }

    .status-history-modal .modal-header .modal-title {
        font-weight: 700;
        font-size: 20px;
    }

    .status-history-modal .modal-header .btn-close {
        filter: invert(1);
        opacity: 1;
    }

    .status-history-modal .modal-body {
        padding: 30px;
        background: white;
    }

    .status-history-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .status-history-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        border: 2px solid;
        position: relative;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .status-history-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .status-history-card.status-negotiation {
        border-color: #28a745;
        background: rgba(40, 167, 69, 0.05);
    }

    .status-history-card.status-on-hold,
    .status-history-card.status-visit-scheduled {
        border-color: #6c757d;
        background: rgba(108, 117, 125, 0.05);
    }

    .status-history-card.status-new {
        border-color: #ffc107;
        background: rgba(255, 193, 7, 0.05);
    }

    .status-history-card.status-follow-up {
        border-color: #17a2b8;
        background: rgba(23, 162, 184, 0.05);
    }

    .status-history-card.status-in-progress {
        border-color: #17a2b8;
        background: rgba(23, 162, 184, 0.05);
    }

    .status-history-card.status-completed {
        border-color: #28a745;
        background: rgba(40, 167, 69, 0.05);
    }

    .status-history-empty {
        text-align: center;
        padding: 20px;
        color: #999;
        font-style: italic;
    }

    /* Dark Mode for Status Update Panel */
    body.dark-mode .status-update-panel {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.1);
    }

    body.dark-mode .status-update-header h5 {
        color: #fff;
    }

    body.dark-mode .status-update-form .form-label {
        color: #aaa;
    }

    body.dark-mode .status-update-form .form-select,
    body.dark-mode .status-update-form .form-control {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    body.dark-mode .status-history-title {
        color: #fff;
    }

    body.dark-mode .status-history-item {
        background: rgba(255, 255, 255, 0.05);
        border-left-color: var(--accent-red);
    }

    body.dark-mode .status-history-item::before {
        background: var(--accent-red);
    }

    body.dark-mode .status-history-status strong {
        color: #fff;
    }

    body.dark-mode .status-history-date {
        color: #aaa;
    }

    body.dark-mode .status-history-notes {
        color: #fff;
    }

    body.dark-mode .status-history-user {
        color: #aaa;
    }

    body.dark-mode .status-history-modal .modal-body {
        background: #1a1a1a;
        color: #fff;
        overflow-y: auto;
        max-height: 80vh;
        padding: 30px;
    }

    body.dark-mode .status-history-modal .modal-content {
        background: #1a1a1a;
        border: 1px solid #404040;
    }

    body.dark-mode .status-history-card {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.2) !important;
    }
</style>
@endpush

@section('content')
<div class="leads-container">
    <!-- Dark Mode Toggle -->
    <div class="dark-mode-toggle">
        <label for="darkModeToggle">Light</label>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="darkModeToggle" onchange="toggleDarkMode()">
        </div>
        <label for="darkModeToggle">Dark</label>
    </div>

    <!-- Header -->
    <div class="leads-header">
        <h1>Leads</h1>
        <a href="{{ route('leads.create') }}" class="btn btn-primary" style="background: var(--accent-red); border: none;">
            <i class="bi bi-plus-circle"></i> Add New Lead
        </a>
    </div>

    <!-- Filters -->
    <div class="filters-section">
        <form method="GET" action="{{ route('leads.index') }}" class="row g-3" id="filtersForm">
            <div class="col-md-2">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Name, Phone, Employee">
            </div>
            
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="new" {{ ($filters['status'] ?? '') === 'new' ? 'selected' : '' }}>New</option>
                    <option value="follow-up" {{ ($filters['status'] ?? '') === 'follow-up' ? 'selected' : '' }}>Follow-up</option>
                    <option value="visit-done" {{ ($filters['status'] ?? '') === 'visit-done' ? 'selected' : '' }}>Visit Done</option>
                    <option value="revisit" {{ ($filters['status'] ?? '') === 'revisit' ? 'selected' : '' }}>Revisit</option>
                    <option value="negotiation" {{ ($filters['status'] ?? '') === 'negotiation' ? 'selected' : '' }}>Negotiation</option>
                    <option value="in-progress" {{ ($filters['status'] ?? '') === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ ($filters['status'] ?? '') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="lost" {{ ($filters['status'] ?? '') === 'lost' ? 'selected' : '' }}>Lost</option>
                    @if(auth()->user()->isAdmin())
                    <option value="expired" {{ ($filters['status'] ?? '') === 'expired' ? 'selected' : '' }}>Expired</option>
                    @endif
                </select>
            </div>
            
            @if(auth()->user()->isAdmin())
            <div class="col-md-2">
                <label class="form-label">Filter by Channel Partner</label>
                <select name="broker_id" class="form-select">
                    <option value="">All Channel Partners</option>
                    @foreach(\App\Models\Broker::orderBy('company_name')->get() as $broker)
                        <option value="{{ $broker->id }}" {{ ($filters['broker_id'] ?? '') == $broker->id ? 'selected' : '' }}>
                            {{ $broker->company_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-md-2">
                <label class="form-label">Direct Visit</label>
                <select name="is_direct_visit" class="form-select">
                    <option value="">All</option>
                    <option value="1" {{ ($filters['is_direct_visit'] ?? '') === '1' ? 'selected' : '' }}>Direct Visit</option>
                    <option value="0" {{ ($filters['is_direct_visit'] ?? '') === '0' ? 'selected' : '' }}>Not Direct Visit</option>
                </select>
            </div>
            @endif
            
            <div class="col-md-2">
                <label class="form-label">Type</label>
                <select name="is_duplicate" class="form-select">
                    <option value="">All</option>
                    <option value="0" {{ ($filters['is_duplicate'] ?? '') === '0' ? 'selected' : '' }}>Not Duplicate</option>
                    <option value="1" {{ ($filters['is_duplicate'] ?? '') === '1' ? 'selected' : '' }}>Duplicate</option>
                </select>
            </div>
            
            <div class="col-md-2">
                <label class="form-label">Per Page</label>
                <select name="per_page" class="form-select" id="perPageSelect" onchange="document.getElementById('filtersForm').submit();">
                    @php
                        $currentPerPage = $perPage ?? 50;
                        // If perPage is very high (999999), treat it as "all"
                        $isAll = $currentPerPage > 200 || $currentPerPage == 'all' || $currentPerPage == 'All';
                    @endphp
                    <option value="50" {{ $currentPerPage == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ $currentPerPage == 100 ? 'selected' : '' }}>100</option>
                    <option value="200" {{ $currentPerPage == 200 ? 'selected' : '' }}>200</option>
                    <option value="all" {{ $isAll ? 'selected' : '' }}>All</option>
                </select>
            </div>
            
            <div class="col-md-12 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2" style="background: var(--accent-red); border: none;">Filter</button>
                <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <!-- Leads Grid -->
    @if($leads->count() > 0)
        <div class="leads-grid">
            @foreach($leads as $lead)
                <div class="lead-card @if($lead->isExpired()) expired @endif" data-href="{{ route('leads.show', $lead->id) }}" style="cursor: pointer;">
                    <div class="field-label">CUSTOMER NAME</div>
                    <div class="field-value">{{ $lead->client_name }}</div>

                    <div class="field-label">EMPLOYEE NAME</div>
                    <div class="field-value">{{ $lead->employee_name ?? ($lead->employee->employee_name ?? 'N/A') }}</div>

                    <div class="field-label">BUDGET</div>
                    <div class="field-value">
                        {{ $lead->formatted_budget ?? 'N/A' }}
                    </div>

                    <div class="field-label">STATUS</div>
                    <div class="field-value">
                        <span class="status-badge {{ str_replace('_', '-', $lead->status) }}">
                            {{ ucfirst(str_replace('-', ' ', $lead->status)) }}
                        </span>
                    </div>

                    <div class="divider"></div>

                    <button type="button" class="btn-view-more" onclick="event.stopPropagation(); openLeadDetailsModal('{{ $lead->id }}')">
                        View More
                    </button>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="pagination-wrapper">
            {{ $leads->appends(request()->query())->links() }}
        </div>
    @else
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h3>No leads found</h3>
            <p>Try adjusting your filters or add a new lead.</p>
        </div>
    @endif
</div>

<!-- Lead Details Modal -->
<div class="modal fade lead-details-modal" id="leadDetailsModal" tabindex="-1" aria-labelledby="leadDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="leadDetailsModalLabel">
                    <i class="bi bi-person-circle"></i> Customer Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="leadDetailsModalBody">
                <!-- Content will be loaded via AJAX -->
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" id="editLeadLink" class="btn btn-primary" style="background: var(--accent-red); border: none; display: none;">
                    <i class="bi bi-pencil"></i> Edit Lead
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Status History Modal -->
<div class="modal fade status-history-modal" id="statusHistoryModal" tabindex="-1" aria-labelledby="statusHistoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusHistoryModalLabel">Customer Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="statusHistoryModalBody">
                <!-- Content will be loaded via AJAX -->
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Dark Mode Toggle
    function toggleDarkMode() {
        const toggle = document.getElementById('darkModeToggle');
        const body = document.body;
        
        if (toggle.checked) {
            body.classList.add('dark-mode');
            localStorage.setItem('darkMode', 'enabled');
        } else {
            body.classList.remove('dark-mode');
            localStorage.setItem('darkMode', 'disabled');
        }
    }

    // Load dark mode preference
    document.addEventListener('DOMContentLoaded', function() {
        const darkMode = localStorage.getItem('darkMode');
        const toggle = document.getElementById('darkModeToggle');
        
        if (darkMode === 'enabled') {
            toggle.checked = true;
            document.body.classList.add('dark-mode');
        }

        // Handle lead card clicks
        document.querySelectorAll('.lead-card[data-href]').forEach(card => {
            card.addEventListener('click', function(e) {
                // Don't navigate if clicking on the View More button
                if (!e.target.closest('.btn-view-more')) {
                    const leadId = this.dataset.href.split('/').pop();
                    openLeadDetailsModal(leadId);
                }
            });
        });
    });

    // Open Lead Details Modal
    function openLeadDetailsModal(leadId) {
        const modal = new bootstrap.Modal(document.getElementById('leadDetailsModal'));
        const modalBody = document.getElementById('leadDetailsModalBody');
        const userRole = '{{ auth()->user()->role }}';
        const isBroker = userRole === 'broker';
        
        // Show loading
        modalBody.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `;
        
        modal.show();
        
        // Fetch lead details via API
        fetch(`/api/leads/${leadId}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            // Set edit link and show/hide based on permissions
            const editLink = document.getElementById('editLeadLink');
            editLink.href = `/leads/${leadId}/edit`;
            if (data.can_edit) {
                editLink.style.display = 'inline-block';
            } else {
                editLink.style.display = 'none';
            }
            
            // Build modal content
            let modalContent = `
                <div class="lead-info-section">
                    <div class="lead-info-header">
                        <i class="bi bi-info-circle"></i>
                        <h5>Lead Information</h5>
                        <span class="status-tag ${data.status ? data.status.replace(/_/g, '-') : 'new'}">
                            ${data.status ? data.status.charAt(0).toUpperCase() + data.status.slice(1).replace(/-/g, ' ') : 'New'}
                        </span>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-field">
                                <div class="info-field-label">Registration Type</div>
                                <div class="info-field-value">${data.registration_type ? data.registration_type.charAt(0).toUpperCase() + data.registration_type.slice(1) : 'N/A'}</div>
                            </div>
                            <div class="info-field">
                                <div class="info-field-label">Contact Number</div>
                                <div class="info-field-value">${data.client_contact_number || 'N/A'}</div>
                            </div>
                            <div class="info-field">
                                <div class="info-field-label">Channel Partner Name</div>
                                <div class="info-field-value">${data.broker?.company_name || 'N/A'}</div>
                            </div>
                            <div class="info-field">
                                <div class="info-field-label">Current City</div>
                                <div class="info-field-value">${data.current_living_city || 'N/A'}</div>
                            </div>
                            <div class="info-field">
                                <div class="info-field-label">Preferred Size</div>
                                <div class="info-field-value">${data.preferred_size || 'N/A'}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-field">
                                <div class="info-field-label">Client Name</div>
                                <div class="info-field-value">${data.client_name || 'N/A'}</div>
                            </div>
                            <div class="info-field">
                                <div class="info-field-label">Employee Name</div>
                                <div class="info-field-value">${data.employee_name || data.employee?.employee_name || 'N/A'}</div>
                            </div>
                            <div class="info-field">
                                <div class="info-field-label">Occupation</div>
                                <div class="info-field-value">${data.occupation || 'N/A'}</div>
                            </div>
                            <div class="info-field">
                                <div class="info-field-label">Visit Date</div>
                                <div class="info-field-value">
                                    ${data.visit_date ? new Date(data.visit_date + 'T00:00:00').toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : 'N/A'}
                                </div>
                            </div>
                            <div class="info-field">
                                <div class="info-field-label">Budget</div>
                                <div class="info-field-value">
                                    ${data.formatted_budget ? data.formatted_budget : (data.client_budget ? '₹' + parseFloat(data.client_budget).toLocaleString('en-IN') : 'N/A')}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Add Remark, Purpose, Finalize Time Period sections as individual info-field cards
            if (data.remark) {
                modalContent += `
                    <div class="info-field">
                        <div class="info-field-label">REMARK</div>
                        <div class="info-field-value">${data.remark}</div>
                    </div>
                `;
            }
            
            if (data.purpose) {
                modalContent += `
                    <div class="info-field">
                        <div class="info-field-label">PURPOSE</div>
                        <div class="info-field-value">${data.purpose.charAt(0).toUpperCase() + data.purpose.slice(1)}</div>
                    </div>
                `;
            }
            
            if (data.finalize_time_period) {
                modalContent += `
                    <div class="info-field">
                        <div class="info-field-label">FINALIZE TIME PERIOD</div>
                        <div class="info-field-value">${data.finalize_time_period}</div>
                    </div>
                `;
            }
            
            // Add Lock-In Period Information Section
            modalContent += `
                <div class="lock-in-section" style="background: #d4edda; border: 2px solid #28a745; border-radius: 10px; padding: 20px; margin-top: 30px;">
                    <div class="lock-in-header" style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                        <i class="bi bi-lock-fill" style="color: #155724; font-size: 20px;"></i>
                        <h5 style="margin: 0; color: #155724; font-weight: 600;">Lock-In Period Information</h5>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="lock-in-field" style="background: white; border-radius: 8px; padding: 12px 15px; margin-bottom: 10px;">
                                <div class="lock-in-field-label" style="color: #666; font-size: 11px; font-weight: 600; text-transform: uppercase; margin-bottom: 3px;">Site Visit Date</div>
                                <div class="lock-in-field-value" style="color: #333; font-size: 14px; font-weight: 500;">
                                    ${data.visit_date_formatted || data.visit_date ? (data.visit_date_formatted || new Date(data.visit_date + 'T00:00:00').toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })) : '<span class="text-muted">N/A</span>'}
                                </div>
                            </div>
                            <div class="lock-in-field" style="background: white; border-radius: 8px; padding: 12px 15px; margin-bottom: 10px;">
                                <div class="lock-in-field-label" style="color: #666; font-size: 11px; font-weight: 600; text-transform: uppercase; margin-bottom: 3px;">Lock-In Period</div>
                                <div class="lock-in-field-value" style="color: #333; font-size: 14px; font-weight: 500;">
                                    ${data.effective_lock_in_period ? '<strong>' + data.effective_lock_in_period + ' Days</strong>' : (data.lock_effective_days ? '<strong>' + data.lock_effective_days + ' Days</strong>' : '<span class="text-muted">N/A</span>')}
                                </div>
                            </div>
                            <div class="lock-in-field" style="background: white; border-radius: 8px; padding: 12px 15px; margin-bottom: 10px;">
                                <div class="lock-in-field-label" style="color: #666; font-size: 11px; font-weight: 600; text-transform: uppercase; margin-bottom: 3px;">Lock-In End Date</div>
                                <div class="lock-in-field-value" style="color: #333; font-size: 14px; font-weight: 500;">
                                    ${(function() {
                                        if (data.lockin_end_formatted || data.lockin_end) {
                                            return '<strong>' + (data.lockin_end_formatted || new Date(data.lockin_end + 'T00:00:00').toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })) + '</strong>';
                                        } else if (data.effective_lock_in_period && data.visit_date) {
                                            const visitDate = new Date(data.visit_date + 'T00:00:00');
                                            const endDate = new Date(visitDate);
                                            endDate.setDate(endDate.getDate() + parseInt(data.effective_lock_in_period));
                                            return '<strong>' + endDate.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) + '</strong>';
                                        } else {
                                            return '<span class="text-muted">N/A</span>';
                                        }
                                    })()}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="lock-in-field" style="background: white; border-radius: 8px; padding: 12px 15px; margin-bottom: 10px;">
                                <div class="lock-in-field-label" style="color: #666; font-size: 11px; font-weight: 600; text-transform: uppercase; margin-bottom: 3px;">Locked By</div>
                                <div class="lock-in-field-value" style="color: #333; font-size: 14px; font-weight: 500;">
                                    ${data.locked_by_name && data.locked_by_name !== 'N/A' ? '<strong style="font-size: 16px; color: #155724;">' + data.locked_by_name + '</strong>' + (data.locked_by_type ? '<br><small class="text-muted" style="font-size: 12px;">' + data.locked_by_type + '</small>' : '') : '<span class="text-muted">Not Locked</span>'}
                                </div>
                            </div>
                            <div class="lock-in-field" style="background: white; border-radius: 8px; padding: 12px 15px; margin-bottom: 10px;">
                                <div class="lock-in-field-label" style="color: #666; font-size: 11px; font-weight: 600; text-transform: uppercase; margin-bottom: 3px;">Remaining Days</div>
                                <div class="lock-in-field-value" style="color: #333; font-size: 14px; font-weight: 500;">
                                    ${(function() {
                                        let daysRemaining = data.days_remaining;
                                        if (daysRemaining === null || daysRemaining === undefined) {
                                            if (data.lockin_end) {
                                                const endDate = new Date(data.lockin_end + 'T00:00:00');
                                                const today = new Date();
                                                today.setHours(0, 0, 0, 0);
                                                const diffTime = endDate - today;
                                                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                                                daysRemaining = diffDays >= 0 ? diffDays : null;
                                            } else if (data.effective_lock_in_period && data.visit_date) {
                                                const visitDate = new Date(data.visit_date + 'T00:00:00');
                                                const endDate = new Date(visitDate);
                                                endDate.setDate(endDate.getDate() + parseInt(data.effective_lock_in_period));
                                                const today = new Date();
                                                today.setHours(0, 0, 0, 0);
                                                const diffTime = endDate - today;
                                                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                                                daysRemaining = diffDays >= 0 ? diffDays : null;
                                            }
                                        }
                                        if (daysRemaining !== null && daysRemaining !== undefined && daysRemaining > 0) {
                                            return '<span style="background: #28a745; color: #fff; font-weight: bold; padding: 6px 12px; border-radius: 15px; font-size: 13px;">' + daysRemaining + ' ' + (daysRemaining === 1 ? 'Day' : 'Days') + ' Remaining</span>';
                                        } else if (daysRemaining === 0) {
                                            return '<span style="background: #ffc107; color: #000; font-weight: bold; padding: 6px 12px; border-radius: 15px; font-size: 13px;">0 Days Remaining</span>';
                                        } else if (data.lock_status === 'expired') {
                                            return '<span style="background: #6c757d; color: #fff; padding: 6px 12px; border-radius: 15px; font-size: 13px;">Expired</span>';
                                        } else {
                                            return '<span style="background: #6c757d; color: #fff; padding: 6px 12px; border-radius: 15px; font-size: 13px;">Not Locked</span>';
                                        }
                                    })()}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Add Status Update Panel (hide if not locked, or for brokers if expired)
            if (data.is_locked && !(isBroker && data.is_expired)) {
                modalContent += `
                <div class="status-update-panel">
                    <div class="status-update-header">
                        <i class="bi bi-plus-circle"></i>
                        <h5>Add New Status</h5>
                    </div>
                    <form method="POST" action="/leads/${leadId}/status" class="status-update-form" id="statusUpdateForm">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select" required>
                                        <option value="">Select Status</option>
                                        <option value="new" ${data.status === 'new' ? 'selected' : ''}>New</option>
                                        <option value="follow-up" ${data.status === 'follow-up' ? 'selected' : ''}>Follow-up</option>
                                        <option value="visit-done" ${data.status === 'visit-done' ? 'selected' : ''}>Visit Done</option>
                                        <option value="revisit" ${data.status === 'revisit' ? 'selected' : ''}>Revisit</option>
                                        <option value="negotiation" ${data.status === 'negotiation' ? 'selected' : ''}>Negotiation</option>
                                        <option value="in-progress" ${data.status === 'in-progress' ? 'selected' : ''}>In Progress</option>
                                        <option value="completed" ${data.status === 'completed' ? 'selected' : ''}>Completed</option>
                                        <option value="on-hold" ${data.status === 'on-hold' ? 'selected' : ''}>On Hold</option>
                                        <option value="visit-scheduled" ${data.status === 'visit-scheduled' ? 'selected' : ''}>Visit Scheduled</option>
                                        <option value="lost" ${data.status === 'lost' ? 'selected' : ''}>Lost</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Date & Time</label>
                                    <input type="datetime-local" name="status_date" class="form-control" value="${new Date().toISOString().slice(0, 16)}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Notes (Optional)</label>
                                    <textarea name="notes" class="form-control" rows="1" placeholder="Add any notes about this status update..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="status-update-actions">
                            <button type="submit" class="btn btn-add-status">
                                <i class="bi bi-check-circle"></i> Add Status
                            </button>
                        </div>
                    </form>

                    <!-- Status History Button -->
                    <div class="status-history-button-section">
                        <button type="button" class="btn btn-view-status-history" onclick="openStatusHistoryModal(${leadId})">
                            <i class="bi bi-clock-history"></i> View Status History
                        </button>
                    </div>
                </div>
                `;
            }
            
            modalBody.innerHTML = modalContent;
            
            // Attach form submit handler
            const statusForm = document.getElementById('statusUpdateForm');
            if (statusForm) {
                statusForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    submitStatusUpdate(leadId, this);
                });
            }
            
            // Ensure dark mode is applied
            const darkMode = localStorage.getItem('darkMode');
            if (darkMode === 'enabled') {
                document.body.classList.add('dark-mode');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            modalBody.innerHTML = '<div class="alert alert-danger">Error loading lead details. <a href="/leads/' + leadId + '">View full page</a></div>';
        });
    }

    // Submit Status Update
    function submitStatusUpdate(leadId, form) {
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Updating...';
        
        fetch(`/leads/${leadId}/status`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload modal content
                openLeadDetailsModal(leadId);
                // Show success message
                const alert = document.createElement('div');
                alert.className = 'alert alert-success alert-dismissible fade show';
                alert.innerHTML = data.message || 'Status updated successfully!';
                document.getElementById('leadDetailsModalBody').insertBefore(alert, document.getElementById('leadDetailsModalBody').firstChild);
                setTimeout(() => alert.remove(), 3000);
            } else {
                alert(data.message || 'Error updating status');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating status. Please try again.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    }

    // Open Status History Modal
    function openStatusHistoryModal(leadId) {
        const modal = document.getElementById('statusHistoryModal');
        const modalBody = document.getElementById('statusHistoryModalBody');
        
        if (!modal || !modalBody) {
            console.error('Status history modal elements not found');
            alert('Status history modal not found. Please refresh the page.');
            return;
        }
        
        // Show loading
        modalBody.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `;
        
        const bootstrapModal = new bootstrap.Modal(modal);
        bootstrapModal.show();
        
        // Fetch lead details via API
        fetch(`/api/leads/${leadId}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            credentials: 'same-origin'
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.status_history && data.status_history.length > 0) {
                let historyContent = `
                    <div class="status-history-header">
                        <i class="bi bi-bar-chart-fill"></i>
                        <h5>Status History (Date-wise)</h5>
                    </div>
                    <div class="status-history-list">
                `;
                
                data.status_history.forEach(history => {
                    const statusName = history.status.charAt(0).toUpperCase() + history.status.slice(1).replace(/-/g, ' ');
                    historyContent += `
                        <div class="status-history-item">
                            <div class="status-history-status">
                                <strong>${statusName}</strong>
                            </div>
                            <div class="status-history-date">${history.created_at}</div>
                            ${history.notes ? `<div class="status-history-notes">${history.notes}</div>` : ''}
                            <div class="status-history-user">By: ${history.created_by}</div>
                        </div>
                    `;
                });
                
                historyContent += `
                    </div>
                `;
                modalBody.innerHTML = historyContent;
            } else {
                modalBody.innerHTML = `
                    <div class="status-history-header">
                        <i class="bi bi-bar-chart-fill"></i>
                        <h5>Status History (Date-wise)</h5>
                    </div>
                    <div class="status-history-empty">
                        <p>No status history available.</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading status history:', error);
            modalBody.innerHTML = `
                <div class="status-history-header">
                    <i class="bi bi-bar-chart-fill"></i>
                    <h5>Status History (Date-wise)</h5>
                </div>
                <div class="alert alert-danger">
                    <p>Error loading status history. Please try again or <a href="/leads/${leadId}">view full page</a>.</p>
                    <small>Error: ${error.message}</small>
                </div>
            `;
        });
    }

</script>
@endpush
@endsection
