import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Users, Calculator, Package, TrendingUp, Shield, Globe } from 'lucide-react';

export default function Welcome() {
    const features = [
        {
            icon: <Users className="h-8 w-8 text-emerald-600" />,
            title: 'Manajemen Jamaah',
            description: 'Kelola data jamaah lengkap dengan status pembayaran dan informasi paket'
        },
        {
            icon: <Calculator className="h-8 w-8 text-blue-600" />,
            title: 'Transaksi Keuangan',
            description: 'Catat dan pantau semua transaksi keuangan dengan chart of accounts'
        },
        {
            icon: <Package className="h-8 w-8 text-purple-600" />,
            title: 'Paket Travel',
            description: 'Kelola paket umroh, haji, dan wisata religi dengan detail lengkap'
        },
        {
            icon: <TrendingUp className="h-8 w-8 text-orange-600" />,
            title: 'Laporan Keuangan',
            description: 'Dashboard analitik dan laporan keuangan yang komprehensif'
        },
        {
            icon: <Shield className="h-8 w-8 text-red-600" />,
            title: 'Role Management',
            description: 'Akses terpisah untuk Admin dan Owner dengan keamanan tingkat tinggi'
        },
        {
            icon: <Globe className="h-8 w-8 text-teal-600" />,
            title: 'Data Pendukung',
            description: 'Master data airlines, hotels, suppliers, dan marketing partners'
        }
    ];

    const stats = [
        { label: 'Jamaah Terdaftar', value: '500+', color: 'text-emerald-600' },
        { label: 'Paket Tersedia', value: '25+', color: 'text-blue-600' },
        { label: 'Partner Marketing', value: '15+', color: 'text-purple-600' },
        { label: 'Transaksi/Bulan', value: '200+', color: 'text-orange-600' }
    ];

    return (
        <>
            <Head title="Al-Barokah Travel Management System" />
            
            <div className="min-h-screen bg-gradient-to-br from-emerald-50 to-teal-100">
                {/* Header */}
                <header className="bg-white/80 backdrop-blur-sm shadow-sm border-b">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex justify-between items-center py-6">
                            <div className="flex items-center space-x-3">
                                <div className="w-10 h-10 bg-emerald-600 rounded-lg flex items-center justify-center">
                                    <span className="text-white font-bold text-xl">🕌</span>
                                </div>
                                <div>
                                    <h1 className="text-xl font-bold text-gray-900">Al-Barokah Travel</h1>
                                    <p className="text-sm text-gray-600">Management System</p>
                                </div>
                            </div>
                            
                            <div className="flex items-center space-x-4">
                                <Link
                                    href="/login"
                                    className="text-gray-700 hover:text-gray-900 font-medium"
                                >
                                    Masuk
                                </Link>
                                <Button asChild>
                                    <Link href="/register">
                                        Daftar
                                    </Link>
                                </Button>
                            </div>
                        </div>
                    </div>
                </header>

                {/* Hero Section */}
                <section className="py-20">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <div className="mb-8">
                            <h1 className="text-4xl md:text-6xl font-bold text-gray-900 mb-6">
                                🕌 Sistem Manajemen 
                                <span className="text-emerald-600 block mt-2">Travel Haji & Umroh</span>
                            </h1>
                            <p className="text-xl text-gray-600 max-w-3xl mx-auto mb-8">
                                Platform internal terpadu untuk mengelola data jamaah, transaksi keuangan, dan operasional travel haji umroh Anda dengan efisien dan profesional.
                            </p>
                            <div className="flex flex-col sm:flex-row gap-4 justify-center">
                                <Button size="lg" asChild>
                                    <Link href="/register">
                                        🚀 Mulai Sekarang
                                    </Link>
                                </Button>
                                <Button size="lg" variant="outline" asChild>
                                    <Link href="/login">
                                        🔐 Masuk Dashboard
                                    </Link>
                                </Button>
                            </div>
                        </div>

                        {/* Stats */}
                        <div className="grid grid-cols-2 md:grid-cols-4 gap-6 mt-16">
                            {stats.map((stat, index) => (
                                <div key={index} className="bg-white/60 backdrop-blur-sm rounded-lg p-6 border">
                                    <div className={`text-3xl font-bold ${stat.color} mb-2`}>
                                        {stat.value}
                                    </div>
                                    <div className="text-gray-600 text-sm">
                                        {stat.label}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </section>

                {/* Features */}
                <section className="py-20 bg-white/40 backdrop-blur-sm">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="text-center mb-16">
                            <h2 className="text-3xl font-bold text-gray-900 mb-4">
                                ✨ Fitur Lengkap untuk Travel Agency
                            </h2>
                            <p className="text-gray-600 text-lg max-w-2xl mx-auto">
                                Semua yang Anda butuhkan untuk mengelola operasional travel haji umroh dalam satu platform terintegrasi
                            </p>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            {features.map((feature, index) => (
                                <Card key={index} className="bg-white/60 backdrop-blur-sm border-0 shadow-lg hover:shadow-xl transition-shadow">
                                    <CardHeader>
                                        <CardTitle className="flex items-center space-x-3">
                                            {feature.icon}
                                            <span>{feature.title}</span>
                                        </CardTitle>
                                    </CardHeader>
                                    <CardContent>
                                        <p className="text-gray-600">{feature.description}</p>
                                    </CardContent>
                                </Card>
                            ))}
                        </div>
                    </div>
                </section>

                {/* Dashboard Preview */}
                <section className="py-20">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="text-center mb-16">
                            <h2 className="text-3xl font-bold text-gray-900 mb-4">
                                📊 Dashboard yang Powerful
                            </h2>
                            <p className="text-gray-600 text-lg">
                                Interface modern dan intuitif untuk kemudahan pengelolaan
                            </p>
                        </div>

                        <div className="bg-white/60 backdrop-blur-sm rounded-2xl p-8 border shadow-xl">
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                                <div className="bg-gradient-to-r from-emerald-500 to-teal-600 rounded-lg p-6 text-white">
                                    <div className="flex items-center justify-between">
                                        <div>
                                            <p className="text-emerald-100 text-sm">Total Jamaah</p>
                                            <p className="text-2xl font-bold">342</p>
                                        </div>
                                        <Users className="h-8 w-8 text-emerald-200" />
                                    </div>
                                </div>
                                
                                <div className="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg p-6 text-white">
                                    <div className="flex items-center justify-between">
                                        <div>
                                            <p className="text-blue-100 text-sm">Pendapatan</p>
                                            <p className="text-2xl font-bold">15.2M</p>
                                        </div>
                                        <TrendingUp className="h-8 w-8 text-blue-200" />
                                    </div>
                                </div>
                                
                                <div className="bg-gradient-to-r from-purple-500 to-pink-600 rounded-lg p-6 text-white">
                                    <div className="flex items-center justify-between">
                                        <div>
                                            <p className="text-purple-100 text-sm">Paket Aktif</p>
                                            <p className="text-2xl font-bold">18</p>
                                        </div>
                                        <Package className="h-8 w-8 text-purple-200" />
                                    </div>
                                </div>
                                
                                <div className="bg-gradient-to-r from-orange-500 to-red-600 rounded-lg p-6 text-white">
                                    <div className="flex items-center justify-between">
                                        <div>
                                            <p className="text-orange-100 text-sm">Transaksi</p>
                                            <p className="text-2xl font-bold">156</p>
                                        </div>
                                        <Calculator className="h-8 w-8 text-orange-200" />
                                    </div>
                                </div>
                            </div>

                            <div className="mt-8 text-center">
                                <Button size="lg" asChild>
                                    <Link href="/login">
                                        🎯 Lihat Dashboard Lengkap
                                    </Link>
                                </Button>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Footer */}
                <footer className="bg-gray-900 text-white py-12">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div>
                                <div className="flex items-center space-x-3 mb-4">
                                    <div className="w-8 h-8 bg-emerald-600 rounded-lg flex items-center justify-center">
                                        <span className="text-white font-bold">🕌</span>
                                    </div>
                                    <span className="text-xl font-bold">Al-Barokah Travel</span>
                                </div>
                                <p className="text-gray-400">
                                    Sistem manajemen travel haji & umroh yang terpercaya dan professional.
                                </p>
                            </div>
                            
                            <div>
                                <h3 className="font-semibold mb-4">Fitur Utama</h3>
                                <ul className="space-y-2 text-gray-400">
                                    <li>📋 Manajemen Jamaah</li>
                                    <li>💰 Transaksi Keuangan</li>
                                    <li>📦 Kelola Paket Travel</li>
                                    <li>📊 Dashboard Analytics</li>
                                </ul>
                            </div>
                            
                            <div>
                                <h3 className="font-semibold mb-4">Kontak</h3>
                                <ul className="space-y-2 text-gray-400">
                                    <li>📧 info@albarokahtravel.com</li>
                                    <li>📞 021-7654321</li>
                                    <li>📍 Jakarta Selatan</li>
                                    <li>🏢 PPIU-123/2024</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div className="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                            <p>&copy; 2024 Al-Barokah Travel Management System. All rights reserved.</p>
                        </div>
                    </div>
                </footer>
            </div>
        </>
    );
}