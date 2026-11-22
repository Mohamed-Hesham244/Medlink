/**
 * MED LINK - Local Database & Mock Data Layer (Arabic RTL Support)
 * Handles CRUD operations, state persistence, inventory updates, permissions, and business logic.
 */

const DB_KEYS = {
    USERS: 'medlink_users',
    CUSTOMERS: 'medlink_customers',
    ITEMS: 'medlink_items',
    INVOICES: 'medlink_invoices',
    INVOICE_DETAILS: 'medlink_invoice_details',
    PAYMENTS: 'medlink_payments',
    CURRENT_USER_ID: 'medlink_current_user_id',
    INITIALIZED: 'medlink_initialized_ar_v1' // incremented version for Arabic reset
};

const INITIAL_DATA = {
    users: [
        { 
            id: 1, 
            name: 'د. سارة جنكينز', 
            role: 'مسؤول النظام', 
            pass: 'admin123', 
            admin: 1, 
            can_sale: 1, 
            can_buy: 1, 
            can_payment: 1, 
            created_at: '2026-10-01 09:00:00' 
        },
        { 
            id: 2, 
            name: 'أحمد المنصور', 
            role: 'صيدلي أول', 
            pass: 'pharma2026', 
            admin: 0, 
            can_sale: 1, 
            can_buy: 1, 
            can_payment: 0, 
            created_at: '2026-10-02 10:30:00' 
        },
        { 
            id: 3, 
            name: 'نور الهدى', 
            role: 'مدير المخزون', 
            pass: 'stockpass', 
            admin: 0, 
            can_sale: 0, 
            can_buy: 1, 
            can_payment: 0, 
            created_at: '2026-10-05 11:15:00' 
        },
        { 
            id: 4, 
            name: 'زيد كريم', 
            role: 'أمين الصندوق', 
            pass: 'cashier99', 
            admin: 0, 
            can_sale: 1, 
            can_buy: 0, 
            can_payment: 1, 
            created_at: '2026-10-08 08:45:00' 
        }
    ],
    customers: [
        { id: 1, name: 'مستشفى الشفاء المركزي', phone: '+964 770 123 4567', address: 'بغداد، مجمع مدينة الطب', created_at: '2026-10-05' },
        { id: 2, name: 'صيدلية الحكمة المجتمعية', phone: '+964 780 987 6543', address: 'البصرة، شارع العشار', created_at: '2026-10-07' },
        { id: 3, name: 'عيادة د. كريم التخصصية للأطفال', phone: '+964 750 333 4455', address: 'أربيل، طريق دريم سيتي', created_at: '2026-10-10' },
        { id: 4, name: 'شركة الرازي للمستلزمات الطبية (مورد)', phone: '+964 771 555 8899', address: 'بغداد، باب المعظم', created_at: '2026-10-01' },
        { id: 5, name: 'مركز الأمل التخصصي', phone: '+964 782 112 3344', address: 'النجف الأشرف، طريق الكوفة', created_at: '2026-10-12' }
    ],
    items: [
        { id: 1, title: 'أموكسيسيلين 500 ملغم (علبة 20)', quantity: 140 },
        { id: 2, title: 'باراسيتامول وريدي 100 مل محلول حقن', quantity: 85 },
        { id: 3, title: 'سيفترياكسون 1 غم فيال للحقن', quantity: 60 },
        { id: 4, title: 'قلم إنسولين غلارجين 100 وحدة/مل', quantity: 25 },
        { id: 5, title: 'قفازات جراحية معقمة (علبة 50)', quantity: 210 },
        { id: 6, title: 'جهاز قياس ضغط الدم الرقمي', quantity: 14 }, // Critical Stock <= 15
        { id: 7, title: 'أوميبرازول 20 ملغم (علبة 30 كبسولة)', quantity: 115 },
        { id: 8, title: 'محلول ملحي نورمال سلاين 0.9% 500 مل', quantity: 320 },
        { id: 9, title: 'أزيثرومايسين 500 ملغم (شريط 3 حبات)', quantity: 8 },    // Critical Stock <= 15
        { id: 10, title: 'شاش قطني معقم 10 سم', quantity: 4 }     // Critical Stock <= 15
    ],
    invoices: [
        { id: 1001, customer_id: 1, user_id: 2, type: 'sale', total: 183000, invoice_date: '2026-10-18 10:15', portal_link: 'https://portal.health.iq/inv/1001' },
        { id: 1002, customer_id: 4, user_id: 3, type: 'buy', total: 540000, invoice_date: '2026-10-19 11:30', portal_link: 'https://alrazi-supplier.com/orders/8992' },
        { id: 1003, customer_id: 2, user_id: 4, type: 'sale', total: 87500, invoice_date: '2026-10-20 14:20', portal_link: '' },
        { id: 1004, customer_id: 3, user_id: 2, type: 'sale', total: 42500, invoice_date: '2026-10-21 09:45', portal_link: 'https://clinicportal.kareem.iq/rec/1004' },
        { id: 1005, customer_id: 5, user_id: 4, type: 'sale', total: 118000, invoice_date: '2026-10-22 13:10', portal_link: '' }
    ],
    invoice_details: [
        { id: 1, invoice_id: 1001, item_id: 1, price: 4500, discount: 2500, quantity: 20, subtotal: 87500 },
        { id: 2, invoice_id: 1001, item_id: 2, price: 3000, discount: 0, quantity: 20, subtotal: 60000 },
        { id: 3, invoice_id: 1001, item_id: 5, price: 12000, discount: 500, quantity: 3, subtotal: 35500 },
        { id: 4, invoice_id: 1002, item_id: 8, price: 1500, discount: 0, quantity: 200, subtotal: 300000 },
        { id: 5, invoice_id: 1002, item_id: 3, price: 6000, discount: 0, quantity: 40, subtotal: 240000 },
        { id: 6, invoice_id: 1003, item_id: 1, price: 4500, discount: 1000, quantity: 10, subtotal: 44000 },
        { id: 7, invoice_id: 1003, item_id: 7, price: 5500, discount: 500, quantity: 8, subtotal: 43500 },
        { id: 8, invoice_id: 1004, item_id: 4, price: 28000, discount: 500, quantity: 1, subtotal: 27500 },
        { id: 9, invoice_id: 1004, item_id: 2, price: 3000, discount: 0, quantity: 5, subtotal: 15000 },
        { id: 10, invoice_id: 1005, item_id: 4, price: 28000, discount: 1000, quantity: 3, subtotal: 83000 },
        { id: 11, invoice_id: 1005, item_id: 5, price: 12000, discount: 1000, quantity: 3, subtotal: 35000 }
    ],
    payments: [
        { id: 501, customer_id: 1, user_id: 4, money: 150000, type: 'Receive', payment_date: '2026-10-18 14:00' },
        { id: 502, customer_id: 4, user_id: 1, money: 540000, type: 'Pay', payment_date: '2026-10-19 16:30' },
        { id: 503, customer_id: 2, user_id: 4, money: 87500, type: 'Receive', payment_date: '2026-10-20 15:45' },
        { id: 504, customer_id: 3, user_id: 4, money: 42500, type: 'Receive', payment_date: '2026-10-21 12:00' },
        { id: 505, customer_id: 1, user_id: 4, money: 33000, type: 'Receive', payment_date: '2026-10-22 11:20' }
    ]
};

class MedLinkDB {
    constructor() {
        this.init();
    }

    init() {
        if (!localStorage.getItem(DB_KEYS.INITIALIZED)) {
            this.resetToDefaults();
        }
    }

    resetToDefaults() {
        localStorage.setItem(DB_KEYS.USERS, JSON.stringify(INITIAL_DATA.users));
        localStorage.setItem(DB_KEYS.CUSTOMERS, JSON.stringify(INITIAL_DATA.customers));
        localStorage.setItem(DB_KEYS.ITEMS, JSON.stringify(INITIAL_DATA.items));
        localStorage.setItem(DB_KEYS.INVOICES, JSON.stringify(INITIAL_DATA.invoices));
        localStorage.setItem(DB_KEYS.INVOICE_DETAILS, JSON.stringify(INITIAL_DATA.invoice_details));
        localStorage.setItem(DB_KEYS.PAYMENTS, JSON.stringify(INITIAL_DATA.payments));
        localStorage.setItem(DB_KEYS.CURRENT_USER_ID, '1'); // Default Dr. Sarah
        localStorage.setItem(DB_KEYS.INITIALIZED, 'true');
    }

    _get(key) {
        try {
            return JSON.parse(localStorage.getItem(key)) || [];
        } catch (e) {
            console.error("Storage error:", e);
            return [];
        }
    }

    _set(key, data) {
        localStorage.setItem(key, JSON.stringify(data));
    }

    // -----------------------------------------------------------------
    // CURRENT LOGGED IN USER & AUTH
    // -----------------------------------------------------------------
    isLoggedIn() {
        return !!localStorage.getItem(DB_KEYS.CURRENT_USER_ID);
    }

    getCurrentUser() {
        const uid = Number(localStorage.getItem(DB_KEYS.CURRENT_USER_ID)) || 1;
        const user = this.getUser(uid);
        return user || this.getUsers()[0] || { id: 1, name: 'د. سارة جنكينز', role: 'مسؤول النظام', admin: 1, can_sale: 1, can_buy: 1, can_payment: 1 };
    }

    setCurrentUser(id) {
        localStorage.setItem(DB_KEYS.CURRENT_USER_ID, String(id));
    }

    login(name, pass) {
        const users = this.getUsers();
        const user = users.find(u => u.name.trim().toLowerCase() === name.trim().toLowerCase() && u.pass === pass);
        if (user) {
            this.setCurrentUser(user.id);
            return { success: true, user };
        }
        return { success: false, message: 'اسم الموظف أو كلمة المرور غير صحيحة.' };
    }

    register(name, role, pass) {
        const users = this.getUsers();
        const existing = users.find(u => u.name.trim().toLowerCase() === name.trim().toLowerCase());
        if (existing) {
            return { success: false, message: 'يوجد موظف مسجل بهذا الاسم بالفعل في النظام.' };
        }
        const newUser = this.addUser({
            name: name.trim(),
            role: role || 'صيدلي',
            pass: pass,
            admin: 0,
            can_sale: 1,
            can_buy: 1,
            can_payment: 1
        });
        this.setCurrentUser(newUser.id);
        return { success: true, user: newUser };
    }

    logout() {
        localStorage.removeItem(DB_KEYS.CURRENT_USER_ID);
    }

    // -----------------------------------------------------------------
    // USERS & PERMISSIONS
    // -----------------------------------------------------------------
    getUsers() { return this._get(DB_KEYS.USERS); }
    getUser(id) { return this.getUsers().find(u => u.id === Number(id)); }
    
    addUser(user) {
        const users = this.getUsers();
        const newId = users.length > 0 ? Math.max(...users.map(u => u.id)) + 1 : 1;
        const isAdmin = user.admin ? 1 : 0;
        const newUser = {
            id: newId,
            name: user.name,
            role: user.role || 'موظف',
            pass: user.pass || '123456',
            admin: isAdmin,
            can_sale: isAdmin ? 1 : (user.can_sale ? 1 : 0),
            can_buy: isAdmin ? 1 : (user.can_buy ? 1 : 0),
            can_payment: isAdmin ? 1 : (user.can_payment ? 1 : 0),
            created_at: new Date().toISOString().slice(0, 19).replace('T', ' ')
        };
        users.push(newUser);
        this._set(DB_KEYS.USERS, users);
        return newUser;
    }

    updateUser(id, updatedFields) {
        const users = this.getUsers();
        const index = users.findIndex(u => u.id === Number(id));
        if (index !== -1) {
            const isAdmin = updatedFields.admin !== undefined ? (updatedFields.admin ? 1 : 0) : users[index].admin;
            users[index] = { 
                ...users[index], 
                ...updatedFields,
                admin: isAdmin,
                can_sale: isAdmin ? 1 : (updatedFields.can_sale !== undefined ? (updatedFields.can_sale ? 1 : 0) : (users[index].can_sale !== undefined ? users[index].can_sale : 1)),
                can_buy: isAdmin ? 1 : (updatedFields.can_buy !== undefined ? (updatedFields.can_buy ? 1 : 0) : (users[index].can_buy !== undefined ? users[index].can_buy : 1)),
                can_payment: isAdmin ? 1 : (updatedFields.can_payment !== undefined ? (updatedFields.can_payment ? 1 : 0) : (users[index].can_payment !== undefined ? users[index].can_payment : 1))
            };
            this._set(DB_KEYS.USERS, users);
            return users[index];
        }
        return null;
    }

    deleteUser(id) {
        const users = this.getUsers().filter(u => u.id !== Number(id));
        this._set(DB_KEYS.USERS, users);
    }

    // -----------------------------------------------------------------
    // CUSTOMERS
    // -----------------------------------------------------------------
    getCustomers() { return this._get(DB_KEYS.CUSTOMERS); }
    getCustomer(id) { return this.getCustomers().find(c => c.id === Number(id)); }

    addCustomer(cust) {
        const list = this.getCustomers();
        const newId = list.length > 0 ? Math.max(...list.map(c => c.id)) + 1 : 1;
        const newCustomer = {
            id: newId,
            name: cust.name,
            phone: cust.phone || '',
            address: cust.address || '',
            created_at: new Date().toISOString().slice(0, 10)
        };
        list.push(newCustomer);
        this._set(DB_KEYS.CUSTOMERS, list);
        return newCustomer;
    }

    updateCustomer(id, fields) {
        const list = this.getCustomers();
        const index = list.findIndex(c => c.id === Number(id));
        if (index !== -1) {
            list[index] = { ...list[index], ...fields };
            this._set(DB_KEYS.CUSTOMERS, list);
            return list[index];
        }
        return null;
    }

    deleteCustomer(id) {
        const list = this.getCustomers().filter(c => c.id !== Number(id));
        this._set(DB_KEYS.CUSTOMERS, list);
    }

    // -----------------------------------------------------------------
    // ITEMS / INVENTORY (NON-NEGATIVE QUANTITY)
    // -----------------------------------------------------------------
    getItems() { return this._get(DB_KEYS.ITEMS); }
    getItem(id) { return this.getItems().find(i => i.id === Number(id)); }

    addItem(item) {
        const list = this.getItems();
        const newId = list.length > 0 ? Math.max(...list.map(i => i.id)) + 1 : 1;
        const newItem = {
            id: newId,
            title: item.title,
            quantity: Math.max(0, Number(item.quantity) || 0)
        };
        list.push(newItem);
        this._set(DB_KEYS.ITEMS, list);
        return newItem;
    }

    updateItem(id, fields) {
        const list = this.getItems();
        const index = list.findIndex(i => i.id === Number(id));
        if (index !== -1) {
            const rawQty = fields.quantity !== undefined ? fields.quantity : list[index].quantity;
            list[index] = { 
                ...list[index], 
                title: fields.title !== undefined ? fields.title : list[index].title,
                quantity: Math.max(0, Number(rawQty))
            };
            this._set(DB_KEYS.ITEMS, list);
            return list[index];
        }
        return null;
    }

    adjustStock(itemId, delta) {
        const item = this.getItem(itemId);
        if (item) {
            const newQty = Math.max(0, item.quantity + Number(delta));
            this.updateItem(itemId, { quantity: newQty });
        }
    }

    deleteItem(id) {
        const list = this.getItems().filter(i => i.id !== Number(id));
        this._set(DB_KEYS.ITEMS, list);
    }

    getInvoicesForItem(itemId) {
        const iid = Number(itemId);
        const allDetails = this._get(DB_KEYS.INVOICE_DETAILS).filter(d => d.item_id === iid);
        const invoices = this.getInvoices();

        return allDetails.map(detail => {
            const inv = invoices.find(i => i.id === detail.invoice_id);
            return {
                detail_id: detail.id,
                invoice_id: detail.invoice_id,
                price: detail.price,
                discount: detail.discount,
                quantity: detail.quantity,
                subtotal: detail.subtotal,
                type: inv ? inv.type : 'unknown',
                invoice_date: inv ? inv.invoice_date : '-',
                customer_name: inv ? inv.customer_name : 'جهة غير محددة'
            };
        }).sort((a, b) => b.invoice_id - a.invoice_id);
    }

    getLastPricesForItem(itemId, customerId = null) {
        const iid = Number(itemId);
        const cid = customerId ? Number(customerId) : null;
        const allDetails = this._get(DB_KEYS.INVOICE_DETAILS).filter(d => d.item_id === iid);
        const invoices = this._get(DB_KEYS.INVOICES);

        let lastSalePrice = null;
        let lastBuyPrice = null;
        let lastSaleInvoiceId = null;
        let lastBuyInvoiceId = null;

        for (let i = allDetails.length - 1; i >= 0; i--) {
            const detail = allDetails[i];
            const inv = invoices.find(inv => inv.id === detail.invoice_id);
            if (!inv) continue;

            if (cid && inv.customer_id !== cid) {
                continue;
            }

            if (inv.type === 'sale' && lastSalePrice === null) {
                lastSalePrice = detail.price;
                lastSaleInvoiceId = inv.id;
            }

            if (inv.type === 'buy' && lastBuyPrice === null) {
                lastBuyPrice = detail.price;
                lastBuyInvoiceId = inv.id;
            }

            if (lastSalePrice !== null && lastBuyPrice !== null) break;
        }

        return {
            lastSalePrice: lastSalePrice !== null ? lastSalePrice : 0,
            lastBuyPrice: lastBuyPrice !== null ? lastBuyPrice : 0,
            hasSaleHistory: lastSalePrice !== null,
            hasBuyHistory: lastBuyPrice !== null,
            lastSaleInvoiceId,
            lastBuyInvoiceId
        };
    }

    // -----------------------------------------------------------------
    // INVOICES & DETAILS
    // -----------------------------------------------------------------
    getInvoices() {
        const invoices = this._get(DB_KEYS.INVOICES);
        const customers = this.getCustomers();
        const users = this.getUsers();

        return invoices.map(inv => {
            const customer = customers.find(c => c.id === inv.customer_id);
            const user = users.find(u => u.id === inv.user_id);
            return {
                ...inv,
                customer_name: customer ? customer.name : 'عميل غير مسجل',
                user_name: user ? user.name : 'موظف غير محدد'
            };
        }).sort((a, b) => b.id - a.id);
    }

    getInvoiceWithDetails(id) {
        const invoices = this.getInvoices();
        const invoice = invoices.find(inv => inv.id === Number(id));
        if (!invoice) return null;

        const allDetails = this._get(DB_KEYS.INVOICE_DETAILS);
        const items = this.getItems();
        const details = allDetails
            .filter(d => d.invoice_id === Number(id))
            .map(d => {
                const itm = items.find(i => i.id === d.item_id);
                return {
                    ...d,
                    item_title: itm ? itm.title : 'صنف محذوف'
                };
            });

        return {
            ...invoice,
            details
        };
    }

    createInvoice(invoiceData, lineItems) {
        const invoices = this._get(DB_KEYS.INVOICES);
        const allDetails = this._get(DB_KEYS.INVOICE_DETAILS);

        const newInvId = invoices.length > 0 ? Math.max(...invoices.map(i => i.id)) + 1 : 1001;
        let runningTotal = 0;

        let detailIdStart = allDetails.length > 0 ? Math.max(...allDetails.map(d => d.id)) + 1 : 1;
        const newDetails = [];

        const loggedUser = this.getCurrentUser();
        const userId = invoiceData.user_id ? Number(invoiceData.user_id) : loggedUser.id;

        lineItems.forEach(line => {
            const price = Math.max(0, Number(line.price) || 0);
            const quantity = Math.max(1, Number(line.quantity) || 1);
            const discount = Math.max(0, Number(line.discount) || 0);
            const subtotal = Math.max(0, (price * quantity) - discount);
            runningTotal += subtotal;

            newDetails.push({
                id: detailIdStart++,
                invoice_id: newInvId,
                item_id: Number(line.item_id),
                price,
                discount,
                quantity,
                subtotal
            });

            if (invoiceData.type === 'sale') {
                this.adjustStock(line.item_id, -quantity);
            } else if (invoiceData.type === 'buy') {
                this.adjustStock(line.item_id, quantity);
            }
        });

        const newInvoice = {
            id: newInvId,
            customer_id: Number(invoiceData.customer_id),
            user_id: userId,
            type: invoiceData.type,
            total: runningTotal,
            invoice_date: new Date().toISOString().slice(0, 16).replace('T', ' '),
            portal_link: invoiceData.portal_link ? invoiceData.portal_link.trim() : ''
        };

        invoices.push(newInvoice);
        this._set(DB_KEYS.INVOICES, invoices);
        this._set(DB_KEYS.INVOICE_DETAILS, [...allDetails, ...newDetails]);

        return newInvoice;
    }

    updateInvoice(id, invoiceData, lineItems) {
        const invoices = this._get(DB_KEYS.INVOICES);
        const invIndex = invoices.findIndex(i => i.id === Number(id));
        if (invIndex === -1) return null;

        const oldInvoice = invoices[invIndex];
        const allDetails = this._get(DB_KEYS.INVOICE_DETAILS);

        // Revert previous stock adjustment
        const oldDetails = allDetails.filter(d => d.invoice_id === Number(id));
        oldDetails.forEach(oldD => {
            if (oldInvoice.type === 'sale') {
                this.adjustStock(oldD.item_id, oldD.quantity);
            } else if (oldInvoice.type === 'buy') {
                this.adjustStock(oldD.item_id, -oldD.quantity);
            }
        });

        const remainingDetails = allDetails.filter(d => d.invoice_id !== Number(id));

        let detailIdStart = allDetails.length > 0 ? Math.max(...allDetails.map(d => d.id)) + 1 : 1;
        let runningTotal = 0;
        const newDetails = [];

        lineItems.forEach(line => {
            const price = Math.max(0, Number(line.price) || 0);
            const quantity = Math.max(1, Number(line.quantity) || 1);
            const discount = Math.max(0, Number(line.discount) || 0);
            const subtotal = Math.max(0, (price * quantity) - discount);
            runningTotal += subtotal;

            newDetails.push({
                id: detailIdStart++,
                invoice_id: Number(id),
                item_id: Number(line.item_id),
                price,
                discount,
                quantity,
                subtotal
            });

            if (invoiceData.type === 'sale') {
                this.adjustStock(line.item_id, -quantity);
            } else if (invoiceData.type === 'buy') {
                this.adjustStock(line.item_id, quantity);
            }
        });

        invoices[invIndex] = {
            ...oldInvoice,
            customer_id: Number(invoiceData.customer_id),
            type: invoiceData.type,
            total: runningTotal,
            portal_link: invoiceData.portal_link !== undefined ? invoiceData.portal_link.trim() : (oldInvoice.portal_link || '')
        };

        this._set(DB_KEYS.INVOICES, invoices);
        this._set(DB_KEYS.INVOICE_DETAILS, [...remainingDetails, ...newDetails]);

        return invoices[invIndex];
    }

    deleteInvoice(id) {
        const invoices = this._get(DB_KEYS.INVOICES);
        const inv = invoices.find(i => i.id === Number(id));
        const allDetails = this._get(DB_KEYS.INVOICE_DETAILS);

        if (inv) {
            const details = allDetails.filter(d => d.invoice_id === Number(id));
            details.forEach(d => {
                if (inv.type === 'sale') {
                    this.adjustStock(d.item_id, d.quantity);
                } else if (inv.type === 'buy') {
                    this.adjustStock(d.item_id, -d.quantity);
                }
            });
        }

        const filteredInvoices = invoices.filter(i => i.id !== Number(id));
        const filteredDetails = allDetails.filter(d => d.invoice_id !== Number(id));
        this._set(DB_KEYS.INVOICES, filteredInvoices);
        this._set(DB_KEYS.INVOICE_DETAILS, filteredDetails);
    }

    // -----------------------------------------------------------------
    // PAYMENTS
    // -----------------------------------------------------------------
    getPayments() {
        const payments = this._get(DB_KEYS.PAYMENTS);
        const customers = this.getCustomers();
        const users = this.getUsers();

        return payments.map(p => {
            const customer = customers.find(c => c.id === p.customer_id);
            const user = users.find(u => u.id === p.user_id);
            return {
                ...p,
                customer_name: customer ? customer.name : 'جهة غير محددة',
                user_name: user ? user.name : 'موظف غير محدد'
            };
        }).sort((a, b) => b.id - a.id);
    }

    addPayment(payment) {
        const list = this._get(DB_KEYS.PAYMENTS);
        const newId = list.length > 0 ? Math.max(...list.map(p => p.id)) + 1 : 501;

        const loggedUser = this.getCurrentUser();
        const userId = payment.user_id ? Number(payment.user_id) : loggedUser.id;

        const newPayment = {
            id: newId,
            customer_id: Number(payment.customer_id),
            user_id: userId,
            money: Math.max(0, Number(payment.money) || 0),
            type: payment.type, // 'Pay' or 'Receive'
            payment_date: new Date().toISOString().slice(0, 16).replace('T', ' ')
        };

        list.push(newPayment);
        this._set(DB_KEYS.PAYMENTS, list);
        return newPayment;
    }

    deletePayment(id) {
        const list = this._get(DB_KEYS.PAYMENTS).filter(p => p.id !== Number(id));
        this._set(DB_KEYS.PAYMENTS, list);
    }

    // -----------------------------------------------------------------
    // CUSTOMER STATEMENT
    // -----------------------------------------------------------------
    getCustomerStatement(customerId) {
        const cid = Number(customerId);
        const customer = this.getCustomer(cid);
        if (!customer) return null;

        const invoices = this.getInvoices().filter(i => i.customer_id === cid);
        const payments = this.getPayments().filter(p => p.customer_id === cid);

        const totalSales = invoices.filter(i => i.type === 'sale').reduce((sum, i) => sum + i.total, 0);
        const totalPurchases = invoices.filter(i => i.type === 'buy').reduce((sum, i) => sum + i.total, 0);

        const totalReceived = payments.filter(p => p.type === 'Receive').reduce((sum, p) => sum + p.money, 0);
        const totalPaid = payments.filter(p => p.type === 'Pay').reduce((sum, p) => sum + p.money, 0);

        const netReceivable = totalSales - totalReceived;
        const netPayable = totalPurchases - totalPaid;

        return {
            customer,
            invoices,
            payments,
            totalSales,
            totalPurchases,
            totalReceived,
            totalPaid,
            netReceivable,
            netPayable
        };
    }

    getCriticalStockCount() {
        return this.getItems().filter(i => i.quantity <= 15).length;
    }
}

// Global instance
window.MedDB = new MedLinkDB();
