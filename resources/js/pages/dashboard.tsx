import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { AppLayout } from '@/components/app-layout';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Users, Package, Calculator, TrendingUp, Clock, CreditCard, AlertCircle, CheckCircle } from 'lucide-react';
import { type BreadcrumbItem } from '@/types';

interface DashboardProps {
    stats: {
        total_jamaah: number;
        active_packages: number;
        outstanding_balance: number;
        recent_transactions: number;
    };
    recent_jamaah: Array<{
        id: number;
        name: string;
        phone: string;
        payment_status: string;
        remaining_balance: number;
        package: {
            name: string;
            type: string;
        };
        marketing_partner?: {
            name: string;
        };
    }>;
    recent_transactions: Array<{
        id: number;
        transaction_date: string;
        description: string;
        debit: number;
        credit: number;
        account: {
            name: string;
            code: string;
        };
        jamaah?: {
            name: string;
        };
    }>;
    packages: Array<{
        id: number;
        name: string;
        type: string;
        price: number;
        departure_date: string;
        available_slots: number;
        capacity: number;
        airline: {
            name: string;
        };
    }>;
    [key: string]: unknown;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

export default function Dashboard({ stats, recent_jamaah, recent_transactions, packages }: DashboardProps) {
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

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard - Al-Barokah Travel" />
            <div className="flex h-full flex-1 flex-col gap-6 rounded-xl p-4 overflow-x-auto">
                {/* Header */}
                <div>
                    <h1 className="text-2xl font-semibold text-gray-900">🕌 Dashboard Al-Barokah Travel</h1>
                    <p className="text-slate-600">Selamat datang di sistem manajemen travel haji & umroh</p>
                </div>

                {/* Stats Cards */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Total Jamaah</CardTitle>
                            <Users className="h-4 w-4 text-emerald-600" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-emerald-600">{stats.total_jamaah}</div>
                            <p className="text-xs text-muted-foreground">jamaah terdaftar</p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Paket Aktif</CardTitle>
                            <Package className="h-4 w-4 text-blue-600" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-blue-600">{stats.active_packages}</div>
                            <p className="text-xs text-muted-foreground">paket tersedia</p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Saldo Tertunggak</CardTitle>
                            <CreditCard className="h-4 w-4 text-orange-600" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-orange-600">
                                {formatCurrency(stats.outstanding_balance)}
                            </div>
                            <p className="text-xs text-muted-foreground">perlu ditagih</p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Transaksi Hari Ini</CardTitle>
                            <Calculator className="h-4 w-4 text-purple-600" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-purple-600">{stats.recent_transactions}</div>
                            <p className="text-xs text-muted-foreground">transaksi tercatat</p>
                        </CardContent>
                    </Card>
                </div>

                {/* Main Content Grid */}
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {/* Recent Jamaah */}
                    <Card>
                        <CardHeader>
                            <div className="flex items-center justify-between">
                                <CardTitle className="flex items-center space-x-2">
                                    <Users className="h-5 w-5 text-emerald-600" />
                                    <span>Jamaah Terbaru</span>
                                </CardTitle>
                                <Button variant="outline" size="sm" asChild>
                                    <Link href="/jamaah">Lihat Semua</Link>
                                </Button>
                            </div>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-4">
                                {recent_jamaah && recent_jamaah.length > 0 ? recent_jamaah.map((jamaah) => (
                                    <div key={jamaah.id} className="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                        <div className="flex-1">
                                            <div className="flex items-center space-x-3 mb-1">
                                                <h3 className="font-medium text-gray-900">{jamaah.name}</h3>
                                                {getPaymentStatusBadge(jamaah.payment_status)}
                                            </div>
                                            <div className="text-sm text-gray-600 space-y-1">
                                                <p>{jamaah.package.name}</p>
                                                <p>{jamaah.phone}</p>
                                                {jamaah.payment_status === 'belum_lunas' && (
                                                    <p className="text-orange-600">
                                                        Sisa: {formatCurrency(jamaah.remaining_balance)}
                                                    </p>
                                                )}
                                            </div>
                                        </div>
                                        <Button variant="ghost" size="sm" asChild>
                                            <Link href={`/jamaah/${jamaah.id}`}>
                                                Detail
                                            </Link>
                                        </Button>
                                    </div>
                                )) : (
                                    <p className="text-gray-500 text-center py-4">Belum ada data jamaah</p>
                                )}
                            </div>
                        </CardContent>
                    </Card>

                    {/* Recent Transactions */}
                    <Card>
                        <CardHeader>
                            <div className="flex items-center justify-between">
                                <CardTitle className="flex items-center space-x-2">
                                    <Calculator className="h-5 w-5 text-purple-600" />
                                    <span>Transaksi Terbaru</span>
                                </CardTitle>
                                <Button variant="outline" size="sm" asChild>
                                    <Link href="/financial-transactions">Lihat Semua</Link>
                                </Button>
                            </div>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-4">
                                {recent_transactions && recent_transactions.length > 0 ? recent_transactions.map((transaction) => (
                                    <div key={transaction.id} className="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                        <div className="flex-1">
                                            <div className="flex items-center justify-between mb-1">
                                                <h3 className="font-medium text-gray-900">{transaction.description}</h3>
                                                <span className="text-sm text-gray-500">
                                                    {formatDate(transaction.transaction_date)}
                                                </span>
                                            </div>
                                            <div className="text-sm text-gray-600 space-y-1">
                                                <p>{transaction.account.code} - {transaction.account.name}</p>
                                                {transaction.jamaah && (
                                                    <p>Jamaah: {transaction.jamaah.name}</p>
                                                )}
                                                <div className="flex justify-between">
                                                    {transaction.debit > 0 && (
                                                        <span className="text-red-600">
                                                            Debit: {formatCurrency(transaction.debit)}
                                                        </span>
                                                    )}
                                                    {transaction.credit > 0 && (
                                                        <span className="text-green-600">
                                                            Kredit: {formatCurrency(transaction.credit)}
                                                        </span>
                                                    )}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                )) : (
                                    <p className="text-gray-500 text-center py-4">Belum ada transaksi</p>
                                )}
                            </div>
                        </CardContent>
                    </Card>
                </div>

                {/* Upcoming Packages */}
                <Card>
                    <CardHeader>
                        <CardTitle className="flex items-center space-x-2">
                            <Package className="h-5 w-5 text-blue-600" />
                            <span>Paket Keberangkatan Terdekat</span>
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            {packages && packages.length > 0 ? packages.map((pkg) => (
                                <div key={pkg.id} className="border rounded-lg p-4 space-y-3">
                                    <div className="flex items-start justify-between">
                                        <h3 className="font-medium text-gray-900">{pkg.name}</h3>
                                        {getPackageTypeBadge(pkg.type)}
                                    </div>
                                    <div className="space-y-2 text-sm text-gray-600">
                                        <div className="flex items-center space-x-2">
                                            <Clock className="h-4 w-4" />
                                            <span>{formatDate(pkg.departure_date)}</span>
                                        </div>
                                        <div className="flex items-center space-x-2">
                                            <TrendingUp className="h-4 w-4" />
                                            <span>{formatCurrency(pkg.price)}</span>
                                        </div>
                                        <div className="flex justify-between">
                                            <span>Sisa slot: {pkg.available_slots}/{pkg.capacity}</span>
                                            <span>{pkg.airline.name}</span>
                                        </div>
                                    </div>
                                    <div className="w-full bg-gray-200 rounded-full h-2">
                                        <div 
                                            className="bg-blue-600 h-2 rounded-full" 
                                            style={{ 
                                                width: `${((pkg.capacity - pkg.available_slots) / pkg.capacity) * 100}%` 
                                            }}
                                        ></div>
                                    </div>
                                </div>
                            )) : (
                                <p className="text-gray-500 col-span-full text-center py-4">Belum ada paket tersedia</p>
                            )}
                        </div>
                    </CardContent>
                </Card>

                {/* Quick Actions */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <Button className="h-16 text-base" asChild>
                        <Link href="/jamaah/create">
                            <Users className="mr-2 h-5 w-5" />
                            Tambah Jamaah
                        </Link>
                    </Button>
                    <Button className="h-16 text-base" variant="outline" asChild>
                        <Link href="/financial-transactions/create">
                            <Calculator className="mr-2 h-5 w-5" />
                            Catat Transaksi
                        </Link>
                    </Button>
                    <Button className="h-16 text-base" variant="outline" asChild>
                        <Link href="/jamaah?payment_status=belum_lunas">
                            <CreditCard className="mr-2 h-5 w-5" />
                            Jamaah Belum Lunas
                        </Link>
                    </Button>
                    <Button className="h-16 text-base" variant="outline" asChild>
                        <Link href="/financial-transactions">
                            <TrendingUp className="mr-2 h-5 w-5" />
                            Laporan Keuangan
                        </Link>
                    </Button>
                </div>
            </div>
        </AppLayout>
    );
}