<style>
.table-container {
    overflow-x: auto; /* Horizontal scroll */
    -webkit-overflow-scrolling: touch; /* Smooth scroll on mobile */
    width: 1100px;
}

.table-container table {
    width: 100%;
    border-collapse: collapse;
}

.table-container th,
.table-container td {
    white-space: nowrap; /* Prevent column text from breaking */
    text-align: left;
    padding: 0.5rem;
    border: 1px solid #e5e7eb; /* Tailwind gray-200 */
}

.table-container th {
    background-color: #f3f4f6; /* Tailwind gray-100 */
    position: sticky;
    top: 0;
    z-index: 10;
}

</style>