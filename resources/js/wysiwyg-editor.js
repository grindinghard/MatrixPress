/**
 * MatrixPress Custom WYSIWYG Editor
 * A lightweight rich text editor built with native browser APIs
 */

class MatrixWYSIWYG {
    constructor(element) {
        this.element = element;
        this.editor = null;
        this.toolbar = null;
        this.hiddenInput = null;
        this.init();
    }

    init() {
        this.createEditor();
        this.createToolbar();
        this.setupEventListeners();
        this.loadContent();
    }

    createEditor() {
        // Create editor container
        const editorContainer = document.createElement('div');
        editorContainer.className = 'matrix-wysiwyg-container';

        // Create toolbar container
        this.toolbar = document.createElement('div');
        this.toolbar.className = 'matrix-wysiwyg-toolbar';

        // Create editor content area
        this.editor = document.createElement('div');
        this.editor.className = 'matrix-wysiwyg-editor';
        this.editor.contentEditable = true;
        this.editor.setAttribute('data-placeholder', 'Start writing your content...');

        // Create hidden input to store content for form submission
        this.hiddenInput = document.createElement('textarea');
        this.hiddenInput.name = this.element.name;
        this.hiddenInput.style.display = 'none';

        // Replace original textarea
        editorContainer.appendChild(this.toolbar);
        editorContainer.appendChild(this.editor);
        editorContainer.appendChild(this.hiddenInput);
        
        this.element.parentNode.insertBefore(editorContainer, this.element);
        this.element.style.display = 'none';
    }

    createToolbar() {
        const buttons = [
            { command: 'bold', icon: '𝐁', title: 'Bold' },
            { command: 'italic', icon: '𝐼', title: 'Italic' },
            { command: 'underline', icon: '𝐔', title: 'Underline' },
            { command: 'strikeThrough', icon: '𝐒', title: 'Strikethrough' },
            { type: 'separator' },
            { command: 'formatBlock', value: 'h1', icon: 'H1', title: 'Heading 1' },
            { command: 'formatBlock', value: 'h2', icon: 'H2', title: 'Heading 2' },
            { command: 'formatBlock', value: 'h3', icon: 'H3', title: 'Heading 3' },
            { command: 'formatBlock', value: 'h4', icon: 'H4', title: 'Heading 4' },
            { command: 'formatBlock', value: 'h5', icon: 'H5', title: 'Heading 5' },
            { command: 'formatBlock', value: 'h6', icon: 'H6', title: 'Heading 6' },
            { command: 'formatBlock', value: 'p', icon: 'P', title: 'Paragraph' },
            { type: 'separator' },
            { command: 'justifyLeft', icon: '⬅', title: 'Align Left' },
            { command: 'justifyCenter', icon: '⬌', title: 'Align Center' },
            { command: 'justifyRight', icon: '➡', title: 'Align Right' },
            { command: 'justifyFull', icon: '⬍', title: 'Justify' },
            { type: 'separator' },
            { command: 'insertUnorderedList', icon: '•', title: 'Bullet List' },
            { command: 'insertOrderedList', icon: '1.', title: 'Numbered List' },
            { type: 'separator' },
            { command: 'undo', icon: '↶', title: 'Undo' },
            { command: 'redo', icon: '↷', title: 'Redo' }
        ];

        buttons.forEach(button => {
            if (button.type === 'separator') {
                const separator = document.createElement('div');
                separator.className = 'matrix-wysiwyg-separator';
                this.toolbar.appendChild(separator);
            } else {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'matrix-wysiwyg-btn';
                btn.innerHTML = button.icon;
                btn.title = button.title;
                btn.setAttribute('data-command', button.command);
                if (button.value) {
                    btn.setAttribute('data-value', button.value);
                }
                
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.executeCommand(button.command, button.value);
                });

                this.toolbar.appendChild(btn);
            }
        });
    }

    executeCommand(command, value = null) {
        this.editor.focus();

        try {
            if (command === 'formatBlock' && value) {
                document.execCommand(command, false, `<${value}>`);
            } else {
                document.execCommand(command, false, value);
            }
        } catch (error) {
            console.warn('Command execution failed:', command, error);
        }

        // Small delay to ensure DOM updates are complete
        setTimeout(() => {
            this.updateContent();
            this.updateToolbarState();
        }, 10);
    }

    setupEventListeners() {
        // Update content on input
        this.editor.addEventListener('input', () => {
            this.updateContent();
        });

        // Update toolbar state on selection change
        this.editor.addEventListener('keyup', () => {
            this.updateToolbarState();
        });

        this.editor.addEventListener('mouseup', () => {
            this.updateToolbarState();
        });

        // Handle paste events to clean up content
        this.editor.addEventListener('paste', (e) => {
            e.preventDefault();

            // Try to get HTML content first, fallback to plain text
            let content = e.clipboardData.getData('text/html');
            if (!content) {
                content = e.clipboardData.getData('text/plain');
            }

            if (content) {
                // Clean up the content by removing unwanted tags and attributes
                const cleanContent = this.cleanPastedContent(content);
                document.execCommand('insertHTML', false, cleanContent);
                this.updateContent();
            }
        });

        // Handle form submission
        const form = this.element.closest('form');
        if (form) {
            form.addEventListener('submit', () => {
                this.updateContent();
            });
        }
    }

    updateContent() {
        const content = this.editor.innerHTML;
        this.hiddenInput.value = content;
        this.element.value = content;
    }

    updateToolbarState() {
        const buttons = this.toolbar.querySelectorAll('.matrix-wysiwyg-btn');
        
        buttons.forEach(button => {
            const command = button.getAttribute('data-command');
            const value = button.getAttribute('data-value');
            
            try {
                let isActive = false;
                
                if (command === 'formatBlock' && value) {
                    const selection = window.getSelection();
                    if (selection.rangeCount > 0) {
                        const range = selection.getRangeAt(0);
                        const element = range.commonAncestorContainer.nodeType === Node.TEXT_NODE 
                            ? range.commonAncestorContainer.parentElement 
                            : range.commonAncestorContainer;
                        
                        let current = element;
                        while (current && current !== this.editor) {
                            if (current.tagName && current.tagName.toLowerCase() === value.toLowerCase()) {
                                isActive = true;
                                break;
                            }
                            current = current.parentElement;
                        }
                    }
                } else {
                    isActive = document.queryCommandState(command);
                }
                
                button.classList.toggle('active', isActive);
            } catch (error) {
                // Ignore errors for unsupported commands
            }
        });
    }

    loadContent() {
        if (this.element.value) {
            this.editor.innerHTML = this.element.value;
        }
    }

    getContent() {
        return this.editor.innerHTML;
    }

    setContent(content) {
        this.editor.innerHTML = content;
        this.updateContent();
    }

    cleanPastedContent(content) {
        // Create a temporary div to parse the HTML
        const temp = document.createElement('div');
        temp.innerHTML = content;

        // Remove unwanted elements
        const unwantedTags = ['script', 'style', 'meta', 'link', 'object', 'embed', 'iframe'];
        unwantedTags.forEach(tag => {
            const elements = temp.querySelectorAll(tag);
            elements.forEach(el => el.remove());
        });

        // Clean attributes from all elements
        const allElements = temp.querySelectorAll('*');
        allElements.forEach(el => {
            // Keep only essential attributes
            const allowedAttrs = ['href', 'src', 'alt', 'title'];
            const attrs = Array.from(el.attributes);
            attrs.forEach(attr => {
                if (!allowedAttrs.includes(attr.name)) {
                    el.removeAttribute(attr.name);
                }
            });
        });

        return temp.innerHTML;
    }
}

// Initialize WYSIWYG editors when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    const textareas = document.querySelectorAll('.matrix-wysiwyg');
    textareas.forEach(textarea => {
        new MatrixWYSIWYG(textarea);
    });
});

// Export for potential external use
window.MatrixWYSIWYG = MatrixWYSIWYG;
