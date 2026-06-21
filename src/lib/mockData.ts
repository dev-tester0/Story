export type InventoryStatus = 'In Stock' | 'Low Stock' | 'Out of Stock';

export interface Medicine {
  id: string;
  name: string;
  category: string;
  stockLevel: number;
  minStockLevel: number;
  price: number;
  status: InventoryStatus;
  expirationDate: string;
}

export const mockInventory: Medicine[] = [
  {
    id: "MED-001",
    name: "Amoxicillin 500mg",
    category: "Antibiotics",
    stockLevel: 450,
    minStockLevel: 100,
    price: 12.99,
    status: "In Stock",
    expirationDate: "2025-10-15",
  },
  {
    id: "MED-002",
    name: "Ibuprofen 400mg",
    category: "Pain Relief",
    stockLevel: 45,
    minStockLevel: 50,
    price: 8.50,
    status: "Low Stock",
    expirationDate: "2026-02-20",
  },
  {
    id: "MED-003",
    name: "Lisinopril 10mg",
    category: "Cardiovascular",
    stockLevel: 0,
    minStockLevel: 30,
    price: 15.75,
    status: "Out of Stock",
    expirationDate: "2024-11-30",
  },
  {
    id: "MED-004",
    name: "Metformin 500mg",
    category: "Diabetes",
    stockLevel: 320,
    minStockLevel: 80,
    price: 9.25,
    status: "In Stock",
    expirationDate: "2025-08-10",
  },
  {
    id: "MED-005",
    name: "Omeprazole 20mg",
    category: "Gastrointestinal",
    stockLevel: 25,
    minStockLevel: 40,
    price: 14.00,
    status: "Low Stock",
    expirationDate: "2025-05-05",
  },
  {
    id: "MED-006",
    name: "Amlodipine 5mg",
    category: "Cardiovascular",
    stockLevel: 150,
    minStockLevel: 50,
    price: 11.50,
    status: "In Stock",
    expirationDate: "2026-01-12",
  },
  {
    id: "MED-007",
    name: "Sertraline 50mg",
    category: "Antidepressants",
    stockLevel: 85,
    minStockLevel: 40,
    price: 18.20,
    status: "In Stock",
    expirationDate: "2025-09-22",
  },
];
