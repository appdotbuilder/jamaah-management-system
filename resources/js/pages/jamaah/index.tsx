import React from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { AppLayout } from '@/components/app-layout';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Users, Search, Plus, Eye, Edit, Trash2, CheckCircle, AlertCircle } from 'lucide-react';
import { type BreadcrumbItem } from '@/types';

interface JamaahIndexProps {
    jamaah: {
        data: Array<{
            id: number;
            name: string;
            phone: string;
            email?: string;
            payment_status: string;
            total_amount: number;
            paid_amount: number;
            remaining_balance: number;
            registration_date: string;
            package: {
                name: string;
                type: string;
            };
            marketing_partner?: {
                name: string;
            };
        }>;
        links: Array<{
            url: string | null;
            label: string;
            active: boolean;
        }>;
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    [key: string]: unknown;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
    {
        title: 'Jamaah',
        href: '/jamaah',
    },
];

export default function JamaahIndex({ jamaah }: JamaahIndexProps) {
    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
        }).format(amount);
    };

    const formatDate = (dateString: string) => {
        return new Date(dateString).toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });
    };

    const getPaymentStatusBadge = (status: string) => {
        return status === 'lunas' ? (
            <Badge variant="default" className="bg-green-100 text-green-800">
                <CheckCircle className="w-3 h-3 mr-1" />
                Lunas
            </Badge>
        ) : (
            <Badge variant="secondary" className="bg-orange-100 text-orange-800">
                <AlertCircle className="w-3 h-3 mr-1" />
                Belum Lunas
            </Badge>
        );
    };

    const getPackageTypeBadge = (type: string) => {
        const badges = {
            umroh: <Badge className="bg-emerald-100 text-emerald-800">Umroh</Badge>,
            haji: <Badge className="bg-purple-100 text-purple-800">Haji</Badge>,
            wisata_religi: <Badge className="bg-blue-100 text-blue-800">Wisata Religi</Badge>
        };
        return badges[type as keyof typeof badges] || <Badge variant="secondary">{type}</Badge>;
    };

    const handleDelete = (id: number, name: string) => {
        if (confirm(`Apakah Anda yakin ingin menghapus jamaah ${name}?`)) {
            router.delete(`/jamaah/${id}`, {
                preserveScroll: true
            });
        }
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Manajemen Jamaah - Al-Barokah Travel" />
            <div className="flex h-full flex-1 flex-col gap-6 rounded-xl p-4">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-semibold text-gray-900 flex items-center space-x-2">
                            <Users className="h-6 w-6 text-emerald-600" />
                            <span>Manajemen Jamaah</span>
                        </h1>
                        <p className="text-slate-600">Kelola data jamaah dan status pembayaran</p>
                    </div>
                    <Button asChild>
                        <Link href="/jamaah/create">
                            <Plus className="mr-2 h-4 w-4" />
                            Tambah Jamaah
                        </Link>
                    </Button>
                </div>

                {/* Filters */}
                <Card>
                    <CardHeader>
                        <CardTitle className="text-lg">Filter & Pencarian</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div className="relative">
                                <Search className="absolute left-3 top-3 h-4 w-4 text-gray-400" />
                                <Input 
                                    placeholder="Cari nama jamaah..." 
                                    className="pl-10"
                                />
                            </div>
                            <Select>
                                <SelectTrigger>
                                    <SelectValue placeholder="Status Pembayaran" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">Semua Status</SelectItem>
                                    <SelectItem value="lunas">Lunas</SelectItem>
                                    <SelectItem value="belum_lunas">Belum Lunas</SelectItem>
                                </SelectContent>
                            </Select>
                            <Select>
                                <SelectTrigger>
                                    <SelectValue placeholder="Jenis Paket" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">Semua Paket</SelectItem>
                                    <SelectItem value="umroh">Umroh</SelectItem>
                                    <SelectItem value="haji">Haji</SelectItem>
                                    <SelectItem value="wisata_religi">Wisata Religi</SelectItem>
                                </SelectContent>
                            </Select>
                            <Button variant="outline">
                                <Search className="mr-2 h-4 w-4" />
                                Cari
                            </Button>
                        </div>
                    </CardContent>
                </Card>

                {/* Stats Summary */}
                <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div className="bg-emerald-50 border border-emerald-200 rounded-lg p-4">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm text-emerald-600">Total Jamaah</p>
                                <p className="text-2xl font-bold text-emerald-700">{jamaah.total}</p>
                            </div>
                            <Users className="h-8 w-8 text-emerald-600" />
                        </div>
                    </div>
                    
                    <div className="bg-orange-50 border border-orange-200 rounded-lg p-4">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm text-orange-600">Belum Lunas</p>
                                <p className="text-2xl font-bold text-orange-700">
                                    {jamaah.data.filter(j => j.payment_status === 'belum_lunas').length}
                                </p>
                            </div>
                            <AlertCircle className="h-8 w-8 text-orange-600" />
                        </div>
                    </div>
                    
                    <div className="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm text-green-600">Sudah Lunas</p>
                                <p className="text-2xl font-bold text-green-700">
                                    {jamaah.data.filter(j => j.payment_status === 'lunas').length}
                                </p>
                            </div>
                            <CheckCircle className="h-8 w-8 text-green-600" />
                        </div>
                    </div>
                </div>

                {/* Jamaah List */}
                <Card>
                    <CardHeader>
                        <CardTitle>Daftar Jamaah</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="space-y-4">
                            {jamaah.data.map((person) => (
                                <div key={person.id} className="border rounded-lg p-4 hover:shadow-md transition-shadow">
                                    <div className="flex items-start justify-between">
                                        <div className="flex-1 space-y-3">
                                            {/* Header */}
                                            <div className="flex items-center space-x-3">
                                                <h3 className="font-semibold text-gray-900">{person.name}</h3>
                                                {getPaymentStatusBadge(person.payment_status)}
                                                {getPackageTypeBadge(person.package.type)}
                                            </div>
                                            
                                            {/* Details Grid */}
                                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                                                <div>
                                                    <p className="text-gray-500">Kontak</p>
                                                    <p className="font-medium">{person.phone}</p>
                                                    {person.email && <p className="text-gray-600">{person.email}</p>}
                                                </div>
                                                
                                                <div>
                                                    <p className="text-gray-500">Paket</p>
                                                    <p className="font-medium">{person.package.name}</p>
                                                    {person.marketing_partner && (
                                                        <p className="text-gray-600">via {person.marketing_partner.name}</p>
                                                    )}
                                                </div>
                                                
                                                <div>
                                                    <p className="text-gray-500">Pembayaran</p>
                                                    <p className="font-medium">{formatCurrency(person.paid_amount)}</p>
                                                    <p className="text-gray-600">dari {formatCurrency(person.total_amount)}</p>
                                                </div>
                                                
                                                <div>
                                                    <p className="text-gray-500">Registrasi</p>
                                                    <p className="font-medium">{formatDate(person.registration_date)}</p>
                                                    {person.payment_status === 'belum_lunas' && (
                                                        <p className="text-orange-600 font-medium">
                                                            Sisa: {formatCurrency(person.remaining_balance)}
                                                        </p>
                                                    )}
                                                </div>
                                            </div>
                                        </div>
                                        
                                        {/* Actions */}
                                        <div className="flex items-center space-x-2 ml-4">
                                            <Button variant="outline" size="sm" asChild>
                                                <Link href={`/jamaah/${person.id}`}>
                                                    <Eye className="h-4 w-4" />
                                                </Link>
                                            </Button>
                                            <Button variant="outline" size="sm" asChild>
                                                <Link href={`/jamaah/${person.id}/edit`}>
                                                    <Edit className="h-4 w-4" />
                                                </Link>
                                            </Button>
                                            <Button 
                                                variant="outline" 
                                                size="sm" 
                                                onClick={() => handleDelete(person.id, person.name)}
                                                className="text-red-600 hover:text-red-700 hover:bg-red-50"
                                            >
                                                <Trash2 className="h-4 w-4" />
                                            </Button>
                                        </div>
                                    </div>
                                </div>
                            ))}

                            {jamaah.data.length === 0 && (
                                <div className="text-center py-12">
                                    <Users className="h-12 w-12 text-gray-400 mx-auto mb-4" />
                                    <h3 className="text-lg font-medium text-gray-900 mb-2">Belum ada data jamaah</h3>
                                    <p className="text-gray-500 mb-4">
                                        Mulai menambahkan data jamaah untuk mengelola operasional travel.
                                    </p>
                                    <Button asChild>
                                        <Link href="/jamaah/create">
                                            <Plus className="mr-2 h-4 w-4" />
                                            Tambah Jamaah Pertama
                                        </Link>
                                    </Button>
                                </div>
                            )}
                        </div>
                    </CardContent>
                </Card>

                {/* Pagination */}
                {jamaah.last_page > 1 && (
                    <div className="flex items-center justify-between">
                        <p className="text-sm text-gray-700">
                            Showing {((jamaah.current_page - 1) * jamaah.per_page) + 1} to {Math.min(jamaah.current_page * jamaah.per_page, jamaah.total)} of {jamaah.total} results
                        </p>
                        <div className="flex items-center space-x-2">
                            {jamaah.links.map((link, index) => (
                                <Button
                                    key={index}
                                    variant={link.active ? "default" : "outline"}
                                    size="sm"
                                    disabled={!link.url}
                                    onClick={() => link.url && router.visit(link.url)}
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            ))}
                        </div>
                    </div>
                )}
            </div>
        </AppLayout>
    );
}