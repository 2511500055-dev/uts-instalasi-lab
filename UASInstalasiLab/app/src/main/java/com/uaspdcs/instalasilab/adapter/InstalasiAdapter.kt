package com.uaspdcs.instalasilab.adapter

import android.view.LayoutInflater
import android.view.ViewGroup
import androidx.recyclerview.widget.RecyclerView
import com.uaspdcs.instalasilab.databinding.ItemInstalasiBinding
import com.uaspdcs.instalasilab.model.Instalasi

class InstalasiAdapter(
    private var items: List<Instalasi> = emptyList(),
    private val onItemClick: (Instalasi) -> Unit = {},
    private val onEdit: (Instalasi) -> Unit = {},
    private  val onHapus: (Instalasi) -> Unit = {}
    ) : RecyclerView.Adapter<InstalasiAdapter.ViewHolder>() {

    inner class ViewHolder (
        private val binding: ItemInstalasiBinding
    ) : RecyclerView.ViewHolder(binding.root) {
        fun bind(m: Instalasi) {
            binding.tvNama.text = m.nama
            binding.tvNim.text = "NIM: ${m.nim}"
            binding.tvJurusan.text = m.jurusan
            binding.root.setOnClickListener { onItemClick(m) }
            binding.btnEdit.setOnClickListener { onEdit(m) }
            binding.btnHapus.setOnClickListener { onHapus(m) }
        }
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): ViewHolder {
            val binding = ItemInstalasiBinding.inflate(
                LayoutInflater.from(parent.context), parent, false
            )
            return ViewHolder(binding)
        }

    override fun onBindViewHolder(holder: ViewHolder, position: Int) {
        holder.bind(items[position])
    }

    override fun getItemCount(): Int = items.size

    fun updateData(newData: List<Instalasi>) {
        items = newData
        notifyDataSetChanged()
    }

    }

