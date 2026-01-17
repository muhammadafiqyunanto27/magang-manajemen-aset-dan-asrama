@once
@push('admin-styles')
<style>
/* Shared admin styles: compact tables, badges, card headers, small action buttons, and basic buttons */

/* Compact Tables */
.compact-table { font-size: 13px; }
.compact-table th, .compact-table td { padding: 6px 8px; vertical-align: middle; }
.compact-table th { font-size: 12px; font-weight: 600; background: linear-gradient(135deg, #4f46e5, #7c3aed); color: #fff; }

/* Card header */
.card-header { background: linear-gradient(135deg, #f8fafc, #e2e8f0); border-bottom: 1px solid #e5e7eb; padding: 12px 20px; }
.card-title { display:flex; align-items:center; color:#1f2937; font-size:16px; font-weight:600; margin:0; }
.card-title i { color:#6b7280; margin-right:8px; }

/* Badges */
.badge { display:inline-flex; align-items:center; padding:3px 8px; border-radius:12px; font-size:10px; font-weight:600; text-transform:uppercase; }
.badge-warning { background:#fef3c7; color:#92400e; }
.badge-danger { background:#fecaca; color:#991b1b; }
.badge-success { background:#d1fae5; color:#065f46; }

/* Action buttons container */
.action-buttons { display:flex; gap:6px; flex-wrap:wrap; align-items:center; }

/* Small action buttons */
.btn-edit-small, .btn-delete-small, .btn-return-small {
  width:auto; height:32px; border-radius:8px; border:none; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; font-size:13px; padding:6px 10px; gap:8px; transition:all .18s ease;
}
.btn-edit-small { background:#f59e0b; color:#fff; }
.btn-edit-small:hover { background:#d97706; }
.btn-delete-small { background:#ef4444; color:#fff; }
.btn-delete-small:hover { background:#dc2626; }
.btn-return-small { background:#10b981; color:#fff; }
.btn-return-small:hover { background:#059669; }

/* Generic admin buttons to align with other pages */
.btn { display:inline-flex; align-items:center; gap:8px; padding:10px 14px; border-radius:8px; font-size:14px; font-weight:600; border:none; cursor:pointer; }
.btn-primary { background:#3b82f6; color:#fff; }
.btn-primary:hover { background:#2563eb; }
.btn-secondary { background:#6b7280; color:#fff; }
.btn-secondary:hover { background:#4b5563; }
.btn-danger { background:#ef4444; color:#fff; }
.btn-danger:hover { background:#dc2626; }
.btn-info { background:#10b981; color:#fff; }
.btn-info:hover { background:#059669; }

/* Table container scroll limits */
.table-container { max-height:420px; overflow-y:auto; }

/* Modal tweaks (consistent look) */
.modal { display:none; position:fixed; z-index:1050; inset:0; background:rgba(0,0,0,0.45); backdrop-filter:blur(4px); padding:24px; box-sizing:border-box; align-items:center; justify-content:center; }
.modal-content { background:#fff; border-radius:12px; width:100%; max-width:820px; box-shadow:0 20px 40px rgba(2,6,23,0.12); border:1px solid rgba(15,23,42,0.06); }
.modal-header { padding:18px 22px; border-bottom:1px solid #eef2f7; display:flex; align-items:center; justify-content:space-between; }
.modal-title { font-size:18px; font-weight:700; color:#0f172a; margin:0; }
.modal-body { padding:20px 26px; max-height:calc(100vh - 220px); overflow-y:auto; }
.modal-actions { padding:14px 22px; border-top:1px solid #eef2f7; display:flex; justify-content:flex-end; gap:10px; background:#fff; }

@media (max-width:768px) {
  .compact-table th, .compact-table td { padding:6px; font-size:13px; }
  .modal-content { max-width:95%; }
}
</style>
@endpush
@endonce
