// src/interface/AssetInterfaces.ts

export interface Asset {
    id: number;
    name: string;
    assetType: 'Pompa' | 'Tangki' | 'Genset';
    lastService: string;
    nextService: string;
    status: 'Operational' | 'Maintenance' | 'Aktif';
}

export interface ServiceRecord {
    id: number;
    assetId: number;
    date: string;
    description: string;
    cost: number;
    partsUsed: string;
}

export interface SparePart {
    id: number;
    name: string;
    assetType: string; // Untuk aset apa digunakan
    stock: number;
    unitPrice: number;
}