export type Project = {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
    technologies: string | null;
    created_at: string;
    updated_at: string;
};

export type ProjectInput = Pick<
    Project,
    'title' | 'description' | 'category' | 'project_url' | 'technologies'
>;
