package com.lsevilla.employeefileservice.repository;

import java.util.List;

import org.springframework.data.jpa.repository.JpaRepository;

import com.lsevilla.employeefileservice.model.EmployeeFileRecord;

public interface EmployeeFileRecordRepository extends JpaRepository<EmployeeFileRecord, Long> {
    List<EmployeeFileRecord> findByUserId(Long userId);
}
