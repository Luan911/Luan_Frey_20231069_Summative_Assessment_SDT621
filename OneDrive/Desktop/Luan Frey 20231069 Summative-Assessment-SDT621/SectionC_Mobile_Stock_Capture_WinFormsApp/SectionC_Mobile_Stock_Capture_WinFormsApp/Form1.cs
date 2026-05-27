using System;
using System.Collections.Generic;
using System.Linq;
using System.Windows.Forms;

namespace SectionC_Mobile_Stock_Capture_WinFormsApp
{
    public partial class Form1 : Form
    {
        private List<StockItem> items = new List<StockItem>();

        public Form1()
        {
            InitializeComponent();
        }

        private void btnAdd_Click(object sender, EventArgs e)
        {
            // validate
            if (string.IsNullOrWhiteSpace(txtCode.Text))
            {
                lblOutput.Text = "Mobile Code is required.";
                return;
            }
            if (string.IsNullOrWhiteSpace(txtMake.Text))
            {
                lblOutput.Text = "Make is required.";
                return;
            }
            if (!int.TryParse(txtQuantity.Text, out int qty) || qty < 0)
            {
                lblOutput.Text = "Quantity must be a non-negative integer.";
                return;
            }
            // check for existing record and update instead of creating duplicates
            var existing = items.FirstOrDefault(i => i.Code == txtCode.Text.Trim());
            if (existing != null)
            {
                existing.Make = txtMake.Text.Trim();
                existing.Quantity = qty;
                lblOutput.Text = "Record Updated";
            }
            else
            {
                items.Add(new StockItem { Code = txtCode.Text.Trim(), Make = txtMake.Text.Trim(), Quantity = qty });
                lblOutput.Text = "Record Added";
            }
            ClearInputs();
        }

        private void btnDelete_Click(object sender, EventArgs e)
        {
            if (string.IsNullOrWhiteSpace(txtCode.Text))
            {
                lblOutput.Text = "Enter Mobile Code to delete.";
                return;
            }
            var existing = items.FirstOrDefault(i => i.Code == txtCode.Text.Trim());
            if (existing == null)
            {
                lblOutput.Text = "Record NOT Found";
                return;
            }
            items.Remove(existing);
            lblOutput.Text = "Record Deleted";
            ClearInputs();
        }

        private void btnFind_Click(object sender, EventArgs e)
        {
            if (string.IsNullOrWhiteSpace(txtCode.Text))
            {
                lblOutput.Text = "Enter Mobile Code to find.";
                return;
            }
            var existing = items.FirstOrDefault(i => i.Code == txtCode.Text.Trim());
            if (existing == null)
            {
                lblOutput.Text = "Record NOT Found";
                return;
            }
            txtMake.Text = existing.Make;
            txtQuantity.Text = existing.Quantity.ToString();
            lblOutput.Text = "Record Found";
        }

        private void ClearInputs()
        {
            txtCode.Text = string.Empty;
            txtMake.Text = string.Empty;
            txtQuantity.Text = string.Empty;
        }

        private class StockItem
        {
            public string Code { get; set; }
            public string Make { get; set; }
            public int Quantity { get; set; }
        }
    }
}
