import React from 'react';
import { AppShell } from '@/components/app-shell';
import { type BreadcrumbItem } from '@/types';

interface AppLayoutProps {
    children: React.ReactNode;
    breadcrumbs?: BreadcrumbItem[];
}

export function AppLayout({ children }: AppLayoutProps) {
    return (
        <AppShell>
            {children}
        </AppShell>
    );
}

export default AppLayout;