export function normalizeEditorContent(content: string): string {
    if (!content.trim()) {
        return '';
    }

    if (/<[a-z][\s\S]*>/i.test(content)) {
        return content;
    }

    return content
        .split(/\n\s*\n/)
        .filter((paragraph) => paragraph.trim() !== '')
        .map((paragraph) => `<p>${paragraph.trim().replace(/\n/g, '<br>')}</p>`)
        .join('');
}

export function isEditorContentEmpty(content: string): boolean {
    const text = content
        .replace(/<[^>]*>/g, ' ')
        .replace(/&nbsp;/g, ' ')
        .trim();

    return text === '';
}
