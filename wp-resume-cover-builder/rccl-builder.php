<?php
/**
 * Plugin Name: Resume & Cover Letter Builder
 * Description: Two-column live preview builder with templates and PDF export.
 * Version: 0.1.0
 * Author: Cursor Assistant
 * License: GPL-2.0-or-later
 */

if (!defined('ABSPATH')) { exit; }

class RCCL_Builder_Plugin {
    const SLUG = 'rccl-builder';

    public function __construct() {
        add_action('admin_menu', [$this, 'register_admin_page']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    public function register_admin_page() {
        add_menu_page(
            __('Resume & Cover Builder', 'rccl'),
            __('Resume Builder', 'rccl'),
            'manage_options',
            self::SLUG,
            [$this, 'render_admin_page'],
            'dashicons-id',
            30
        );
    }

    public function enqueue_assets($hook) {
        if ($hook !== 'toplevel_page_' . self::SLUG) { return; }
        $base = plugin_dir_url(__FILE__);
        wp_enqueue_style(self::SLUG, $base . 'assets/css/admin.css', [], '0.1.0');
        wp_enqueue_script(self::SLUG, $base . 'assets/js/admin.js', ['jquery'], '0.1.0', true);
        wp_localize_script(self::SLUG, 'RCCL_DATA', [
            'nonce' => wp_create_nonce(self::SLUG),
        ]);
    }

    public function render_admin_page() {
        ?>
        <div class="wrap rccl-admin">
            <h1><?php echo esc_html__('Resume & Cover Letter Builder', 'rccl'); ?></h1>
            <div class="rccl-columns">
                <div class="rccl-left">
                    <div class="rccl-tabs">
                        <button class="rccl-tab active" data-tab="resume"><?php echo esc_html__('Resume', 'rccl'); ?></button>
                        <button class="rccl-tab" data-tab="cover"><?php echo esc_html__('Cover Letter', 'rccl'); ?></button>
                    </div>

                    <div class="rccl-form rccl-form--resume" data-form="resume">
                        <div class="rccl-field">
                            <label><?php echo esc_html__('Full Name', 'rccl'); ?></label>
                            <input type="text" data-key="fullName" value="Alex Johnson" />
                        </div>
                        <div class="rccl-field">
                            <label><?php echo esc_html__('Job Title', 'rccl'); ?></label>
                            <input type="text" data-key="jobTitle" value="Senior Software Engineer" />
                        </div>
                        <div class="rccl-grid-2">
                            <div class="rccl-field">
                                <label><?php echo esc_html__('Email', 'rccl'); ?></label>
                                <input type="email" data-key="email" value="alex@example.com" />
                            </div>
                            <div class="rccl-field">
                                <label><?php echo esc_html__('Phone', 'rccl'); ?></label>
                                <input type="text" data-key="phone" value="(555) 123-4567" />
                            </div>
                        </div>
                        <div class="rccl-grid-2">
                            <div class="rccl-field">
                                <label><?php echo esc_html__('Location', 'rccl'); ?></label>
                                <input type="text" data-key="location" value="San Francisco, CA" />
                            </div>
                            <div class="rccl-field">
                                <label><?php echo esc_html__('Website / LinkedIn', 'rccl'); ?></label>
                                <input type="text" data-key="website" value="linkedin.com/in/alexjohnson" />
                            </div>
                        </div>
                        <div class="rccl-field">
                            <label><?php echo esc_html__('Summary', 'rccl'); ?></label>
                            <textarea rows="4" data-key="summary">Results-driven engineer with 8+ years building scalable web applications.</textarea>
                        </div>
                        <div class="rccl-field">
                            <label><?php echo esc_html__('Experience (one per line)', 'rccl'); ?></label>
                            <textarea rows="6" data-key="experience">Lead Engineer at Acme Corp (2021–Present) - Led team of 6
Senior Developer at Beta Inc (2018–2021) - Built microservices
Developer at Gamma LLC (2016–2018) - Full-stack features</textarea>
                        </div>
                        <div class="rccl-field">
                            <label><?php echo esc_html__('Education (one per line)', 'rccl'); ?></label>
                            <textarea rows="4" data-key="education">B.S. Computer Science, State University
Certified Kubernetes Administrator</textarea>
                        </div>
                        <div class="rccl-field">
                            <label><?php echo esc_html__('Skills (comma separated)', 'rccl'); ?></label>
                            <textarea rows="2" data-key="skills">TypeScript, React, Node.js, AWS, PostgreSQL, Docker</textarea>
                        </div>
                    </div>

                    <div class="rccl-form rccl-form--cover" data-form="cover" style="display:none;">
                        <div class="rccl-grid-2">
                            <div class="rccl-field">
                                <label><?php echo esc_html__('Date', 'rccl'); ?></label>
                                <input type="text" data-key="clDate" value="October 4, 2025" />
                            </div>
                            <div class="rccl-field">
                                <label><?php echo esc_html__('Position (Subject)', 'rccl'); ?></label>
                                <input type="text" data-key="clPosition" value="Senior Software Engineer" />
                            </div>
                        </div>
                        <div class="rccl-field">
                            <label><?php echo esc_html__('Recipient Name', 'rccl'); ?></label>
                            <input type="text" data-key="clRecipientName" value="Hiring Manager" />
                        </div>
                        <div class="rccl-field">
                            <label><?php echo esc_html__('Company', 'rccl'); ?></label>
                            <input type="text" data-key="clCompany" value="Acme Corp" />
                        </div>
                        <div class="rccl-field">
                            <label><?php echo esc_html__('Recipient Address', 'rccl'); ?></label>
                            <textarea rows="3" data-key="clRecipientAddress">123 Market St
San Francisco, CA</textarea>
                        </div>
                        <div class="rccl-grid-2">
                            <div class="rccl-field">
                                <label><?php echo esc_html__('Greeting', 'rccl'); ?></label>
                                <input type="text" data-key="clGreeting" value="Dear Hiring Manager," />
                            </div>
                            <div class="rccl-field">
                                <label><?php echo esc_html__('Closing', 'rccl'); ?></label>
                                <input type="text" data-key="clClosing" value="Sincerely," />
                            </div>
                        </div>
                        <div class="rccl-field">
                            <label><?php echo esc_html__('Body', 'rccl'); ?></label>
                            <textarea rows="10" data-key="clBody">I am excited to apply for the Senior Software Engineer role at Acme Corp. With 8+ years of experience delivering scalable platforms, I believe I can contribute immediately to your team.

In my current role, I lead a team of 6 engineers building a multi-tenant SaaS platform on AWS. I focus on clear architecture, testing, and developer experience.

I would love to discuss how my background aligns with your goals.</textarea>
                        </div>
                        <div class="rccl-field">
                            <label><?php echo esc_html__('Signature (optional)', 'rccl'); ?></label>
                            <input type="text" data-key="clSignature" value="Alex Johnson" />
                        </div>
                    </div>
                </div>

                <div class="rccl-right">
                    <div class="rccl-toolbar">
                        <div class="rccl-toolbar-group">
                            <span class="rccl-toolbar-label"><?php echo esc_html__('Templates', 'rccl'); ?></span>
                            <div class="rccl-template-buttons">
                                <button class="button rccl-template-btn active" data-template="modern"><?php echo esc_html__('Modern', 'rccl'); ?></button>
                                <button class="button rccl-template-btn" data-template="classic"><?php echo esc_html__('Classic', 'rccl'); ?></button>
                                <button class="button rccl-template-btn" data-template="compact"><?php echo esc_html__('Compact', 'rccl'); ?></button>
                            </div>
                        </div>
                        <div class="rccl-toolbar-group">
                            <span class="rccl-toolbar-label"><?php echo esc_html__('Colors', 'rccl'); ?></span>
                            <input type="color" id="rccl-color-primary" value="#1f2937" title="Primary" />
                            <input type="color" id="rccl-color-accent" value="#2563eb" title="Accent" />
                            <input type="color" id="rccl-color-text" value="#111827" title="Text" />
                        </div>
                        <div class="rccl-toolbar-group">
                            <span class="rccl-toolbar-label"><?php echo esc_html__('Text', 'rccl'); ?></span>
                            <select id="rccl-font-family">
                                <option value="system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica Neue, Arial, sans-serif"><?php echo esc_html__('Sans', 'rccl'); ?></option>
                                <option value="Georgia, Cambria, Times New Roman, Times, serif"><?php echo esc_html__('Serif', 'rccl'); ?></option>
                                <option value="Monaco, Consolas, 'Liberation Mono', 'Courier New', monospace"><?php echo esc_html__('Mono', 'rccl'); ?></option>
                            </select>
                            <input type="range" id="rccl-font-size" min="12" max="18" step="1" value="14" />
                        </div>
                        <div class="rccl-toolbar-spacer"></div>
                        <div class="rccl-toolbar-group">
                            <button class="button button-primary" id="rccl-download-pdf"><?php echo esc_html__('Download PDF', 'rccl'); ?></button>
                        </div>
                    </div>

                    <div class="rccl-preview-wrapper">
                        <div id="rccl-preview" class="rccl-preview template-modern" data-template="modern" data-mode="resume" style="--rccl-primary:#1f2937;--rccl-accent:#2563eb;--rccl-text:#111827;">
                            <div class="rccl-preview-resume" id="rccl-preview-resume">
                                <header class="rccl-header">
                                    <div class="rccl-name" id="rccl-name">Alex Johnson</div>
                                    <div class="rccl-title" id="rccl-job">Senior Software Engineer</div>
                                    <div class="rccl-contact" id="rccl-contact">alex@example.com • (555) 123-4567 • San Francisco, CA • linkedin.com/in/alexjohnson</div>
                                </header>
                                <section class="rccl-section">
                                    <h2><?php echo esc_html__('Summary', 'rccl'); ?></h2>
                                    <div id="rccl-summary">Results-driven engineer with 8+ years building scalable web applications.</div>
                                </section>
                                <section class="rccl-section">
                                    <h2><?php echo esc_html__('Experience', 'rccl'); ?></h2>
                                    <ul id="rccl-exp-list" class="rccl-list">
                                        <li>Lead Engineer at Acme Corp (2021–Present) - Led team of 6</li>
                                        <li>Senior Developer at Beta Inc (2018–2021) - Built microservices</li>
                                        <li>Developer at Gamma LLC (2016–2018) - Full-stack features</li>
                                    </ul>
                                </section>
                                <section class="rccl-section">
                                    <h2><?php echo esc_html__('Education', 'rccl'); ?></h2>
                                    <ul id="rccl-edu-list" class="rccl-list">
                                        <li>B.S. Computer Science, State University</li>
                                        <li>Certified Kubernetes Administrator</li>
                                    </ul>
                                </section>
                                <section class="rccl-section">
                                    <h2><?php echo esc_html__('Skills', 'rccl'); ?></h2>
                                    <ul id="rccl-skill-list" class="rccl-tags">
                                        <li>TypeScript</li><li>React</li><li>Node.js</li><li>AWS</li><li>PostgreSQL</li><li>Docker</li>
                                    </ul>
                                </section>
                            </div>

                            <div class="rccl-preview-cover" id="rccl-preview-cover" style="display:none;">
                                <header class="rccl-header rccl-header--cover">
                                    <div class="rccl-name" id="rccl-cl-sender-name">Alex Johnson</div>
                                    <div class="rccl-contact" id="rccl-cl-sender-contact">alex@example.com • (555) 123-4567 • San Francisco, CA</div>
                                </header>
                                <div class="rccl-cover-meta">
                                    <div id="rccl-cl-date">October 4, 2025</div>
                                    <div id="rccl-cl-recipient">
                                        <div id="rccl-cl-recipient-name">Hiring Manager</div>
                                        <div id="rccl-cl-company">Acme Corp</div>
                                        <div id="rccl-cl-recipient-address" class="rccl-preline">123 Market St
San Francisco, CA</div>
                                    </div>
                                </div>
                                <div class="rccl-cover-body">
                                    <div id="rccl-cl-greeting">Dear Hiring Manager,</div>
                                    <div id="rccl-cl-body" class="rccl-preline">I am excited to apply for the Senior Software Engineer role at Acme Corp. With 8+ years of experience delivering scalable platforms, I believe I can contribute immediately to your team.

In my current role, I lead a team of 6 engineers building a multi-tenant SaaS platform on AWS. I focus on clear architecture, testing, and developer experience.

I would love to discuss how my background aligns with your goals.</div>
                                    <div id="rccl-cl-closing">Sincerely,</div>
                                    <div id="rccl-cl-signature">Alex Johnson</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}

new RCCL_Builder_Plugin();
